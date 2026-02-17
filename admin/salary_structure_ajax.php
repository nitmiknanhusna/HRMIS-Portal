<?php
include('../includes/config.php');
include('../includes/session.php');

// Check if user is logged in and has admin/manager role
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

$userRole = $_SESSION['srole'];
if ($userRole !== 'Manager' && $userRole !== 'Admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'load':
        loadSalaryStructures();
        break;

    case 'load_employees':
        loadEmployees();
        break;

    case 'add':
        addSalaryStructure();
        break;

    case 'get':
        getSalaryStructure();
        break;

    case 'update':
        updateSalaryStructure();
        break;

    case 'delete':
        deleteSalaryStructure();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function loadSalaryStructures() {
    global $conn;

    $query = "SELECT ss.*, CONCAT(e.first_name, ' ', e.last_name, ' (', e.staff_id, ')') as employee_name,
              (ss.house_allowance + ss.transport_allowance + ss.medical_allowance + ss.other_allowances) as total_allowances
              FROM tblsalarystructure ss
              JOIN tblemployees e ON ss.emp_id = e.emp_id
              ORDER BY e.first_name, e.last_name";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        return;
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $data]);
}

function loadEmployees() {
    global $conn;

    $query = "SELECT emp_id, first_name, last_name, staff_id
              FROM tblemployees
              WHERE emp_id NOT IN (SELECT emp_id FROM tblsalarystructure)
              ORDER BY first_name, last_name";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        return;
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode(['success' => true, 'data' => $data]);
}

function addSalaryStructure() {
    global $conn;

    $emp_id = $_POST['employee'] ?? '';
    $basic_salary = $_POST['basic_salary'] ?? 0;
    $house_allowance = $_POST['house_allowance'] ?? 0;
    $transport_allowance = $_POST['transport_allowance'] ?? 0;
    $medical_allowance = $_POST['medical_allowance'] ?? 0;
    $other_allowances = $_POST['other_allowances'] ?? 0;
    $provident_fund = $_POST['provident_fund'] ?? 0;
    $tax_deduction = $_POST['tax_deduction'] ?? 0;
    $other_deductions = $_POST['other_deductions'] ?? 0;
    $task_incentive_rate = $_POST['task_incentive_rate'] ?? 0;

    // Validate required fields
    if (empty($emp_id) || empty($basic_salary)) {
        echo json_encode(['success' => false, 'message' => 'Employee and basic salary are required']);
        return;
    }

    // Check if salary structure already exists for this employee
    $checkQuery = "SELECT id FROM tblsalarystructure WHERE emp_id = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, 'i', $emp_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['success' => false, 'message' => 'Salary structure already exists for this employee']);
        return;
    }

    // Insert new salary structure
    $query = "INSERT INTO tblsalarystructure
              (emp_id, basic_salary, house_allowance, transport_allowance, medical_allowance,
               other_allowances, provident_fund, tax_deduction, other_deductions, task_incentive_rate)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'idddddddddd',
        $emp_id, $basic_salary, $house_allowance, $transport_allowance, $medical_allowance,
        $other_allowances, $provident_fund, $tax_deduction, $other_deductions, $task_incentive_rate
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Salary structure added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add salary structure: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}

function getSalaryStructure() {
    global $conn;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Salary structure ID is required']);
        return;
    }

    $query = "SELECT ss.*, CONCAT(e.first_name, ' ', e.last_name, ' (', e.staff_id, ')') as employee_name
              FROM tblsalarystructure ss
              JOIN tblemployees e ON ss.emp_id = e.emp_id
              WHERE ss.id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Salary structure not found']);
    }

    mysqli_stmt_close($stmt);
}

function updateSalaryStructure() {
    global $conn;

    $id = $_POST['id'] ?? '';
    $basic_salary = $_POST['basic_salary'] ?? 0;
    $house_allowance = $_POST['house_allowance'] ?? 0;
    $transport_allowance = $_POST['transport_allowance'] ?? 0;
    $medical_allowance = $_POST['medical_allowance'] ?? 0;
    $other_allowances = $_POST['other_allowances'] ?? 0;
    $provident_fund = $_POST['provident_fund'] ?? 0;
    $tax_deduction = $_POST['tax_deduction'] ?? 0;
    $other_deductions = $_POST['other_deductions'] ?? 0;
    $task_incentive_rate = $_POST['task_incentive_rate'] ?? 0;

    // Validate required fields
    if (empty($id) || empty($basic_salary)) {
        echo json_encode(['success' => false, 'message' => 'ID and basic salary are required']);
        return;
    }

    // Update salary structure
    $query = "UPDATE tblsalarystructure SET
              basic_salary = ?, house_allowance = ?, transport_allowance = ?, medical_allowance = ?,
              other_allowances = ?, provident_fund = ?, tax_deduction = ?, other_deductions = ?,
              task_incentive_rate = ?, updated_at = CURRENT_TIMESTAMP
              WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'dddddddddi',
        $basic_salary, $house_allowance, $transport_allowance, $medical_allowance,
        $other_allowances, $provident_fund, $tax_deduction, $other_deductions, $task_incentive_rate, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Salary structure updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update salary structure: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}

function deleteSalaryStructure() {
    global $conn;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Salary structure ID is required']);
        return;
    }

    $query = "DELETE FROM tblsalarystructure WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Salary structure deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete salary structure: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}
?>
