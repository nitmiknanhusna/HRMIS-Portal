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
        loadDeductions();
        break;

    case 'load_employees':
        loadEmployees();
        break;

    case 'add':
        addDeduction();
        break;

    case 'get':
        getDeduction();
        break;

    case 'update':
        updateDeduction();
        break;

    case 'delete':
        deleteDeduction();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function loadDeductions() {
    global $conn;

    $query = "SELECT ed.*, CONCAT(e.first_name, ' ', e.last_name, ' (', e.staff_id, ')') as employee_name
              FROM tblemployeedeductions ed
              JOIN tblemployees e ON ed.emp_id = e.emp_id
              ORDER BY ed.created_at DESC";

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
              WHERE lock_unlock = 0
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

function addDeduction() {
    global $conn;

    $emp_id = $_POST['employee'] ?? '';
    $deduction_type = $_POST['deduction_type'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $description = $_POST['description'] ?? '';
    $is_active = $_POST['is_active'] ?? 1;

    // Validate required fields
    if (empty($emp_id) || empty($deduction_type) || empty($amount)) {
        echo json_encode(['success' => false, 'message' => 'Employee, deduction type, and amount are required']);
        return;
    }

    // Insert new deduction
    $query = "INSERT INTO tblemployeedeductions
              (emp_id, deduction_type, amount, description, is_active)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'isdsi', $emp_id, $deduction_type, $amount, $description, $is_active);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Deduction added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add deduction: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}

function getDeduction() {
    global $conn;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Deduction ID is required']);
        return;
    }

    $query = "SELECT ed.*, CONCAT(e.first_name, ' ', e.last_name, ' (', e.staff_id, ')') as employee_name
              FROM tblemployeedeductions ed
              JOIN tblemployees e ON ed.emp_id = e.emp_id
              WHERE ed.id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Deduction not found']);
    }

    mysqli_stmt_close($stmt);
}

function updateDeduction() {
    global $conn;

    $id = $_POST['id'] ?? '';
    $deduction_type = $_POST['deduction_type'] ?? '';
    $amount = $_POST['amount'] ?? 0;
    $description = $_POST['description'] ?? '';
    $is_active = $_POST['is_active'] ?? 1;

    // Validate required fields
    if (empty($id) || empty($deduction_type) || empty($amount)) {
        echo json_encode(['success' => false, 'message' => 'ID, deduction type, and amount are required']);
        return;
    }

    // Update deduction
    $query = "UPDATE tblemployeedeductions SET
              deduction_type = ?, amount = ?, description = ?, is_active = ?
              WHERE id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'sdsii', $deduction_type, $amount, $description, $is_active, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Deduction updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update deduction: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}

function deleteDeduction() {
    global $conn;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Deduction ID is required']);
        return;
    }

    $query = "DELETE FROM tblemployeedeductions WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Deduction deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete deduction: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}
?>
