<?php
include('../includes/config.php');
include('../includes/session.php');

// Check if user is logged in and has staff role
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

$userRole = $_SESSION['srole'];
if ($userRole !== 'Staff') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$userId = $_SESSION['slogin'];

switch ($action) {
    case 'load':
        loadPayrollHistory();
        break;

    case 'load_payslips':
        loadPayslips();
        break;

    case 'details':
        getPayrollDetails();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function loadPayrollHistory() {
    global $conn, $userId;

    $query = "SELECT p.*, ss.house_allowance, ss.transport_allowance, ss.medical_allowance,
              ss.other_allowances, ss.provident_fund, ss.tax_deduction, ss.other_deductions
              FROM tblpayroll p
              LEFT JOIN tblsalarystructure ss ON p.emp_id = ss.emp_id
              WHERE p.emp_id = ?
              ORDER BY p.payroll_year DESC, p.payroll_month DESC";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    mysqli_stmt_close($stmt);
    echo json_encode(['success' => true, 'data' => $data]);
}

function getPayrollDetails() {
    global $conn, $userId;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Payroll ID is required']);
        return;
    }

    // Verify the payroll belongs to the current user
    $query = "SELECT p.*, ss.house_allowance, ss.transport_allowance, ss.medical_allowance,
              ss.other_allowances, ss.provident_fund, ss.tax_deduction, ss.other_deductions
              FROM tblpayroll p
              LEFT JOIN tblsalarystructure ss ON p.emp_id = ss.emp_id
              WHERE p.id = ? AND p.emp_id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $id, $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Payroll record not found or access denied']);
    }

    mysqli_stmt_close($stmt);
}

function loadPayslips() {
    global $conn, $userId;

    // Debug: Log the user ID being used
    error_log("Loading payslips for user ID: " . $userId);

    // Case-insensitive status check to handle 'approved', 'Approved', 'paid', 'Paid'
    $query = "SELECT p.id, p.payroll_month, p.payroll_year, p.net_salary, p.status, p.created_at
              FROM tblpayroll p
              WHERE p.emp_id = ? AND LOWER(p.status) IN ('approved', 'paid')
              ORDER BY p.payroll_year DESC, p.payroll_month DESC";

    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        error_log("Database error in loadPayslips: " . mysqli_error($conn));
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn), 'data' => []]);
        return;
    }

    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $data = [];
    $count = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        // Ensure status is lowercase for consistent display
        $row['status'] = strtolower($row['status']);
        $data[] = $row;
        $count++;
    }

    mysqli_stmt_close($stmt);

    // Debug: Log the number of records found
    error_log("Found " . $count . " payslip records for user ID: " . $userId);

    // DataTables expects 'data' key for the array
    echo json_encode(['data' => $data]);
}
?>
