<?php
// Test AJAX endpoint for payslips
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$userId = $_SESSION['slogin'];

// Test query
$query = "SELECT p.id, p.payroll_month, p.payroll_year, p.net_salary, p.status, p.created_at
          FROM tblpayroll p
          WHERE p.emp_id = ? AND LOWER(p.status) IN ('approved', 'paid')
          ORDER BY p.payroll_year DESC, p.payroll_month DESC";

$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . mysqli_error($conn),
        'user_id' => $userId,
        'query' => $query
    ]);
    exit();
}

mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $row['status'] = strtolower($row['status']);
    $data[] = $row;
}

mysqli_stmt_close($stmt);

// Also get all records (regardless of status) for debugging
$allQuery = "SELECT p.id, p.payroll_month, p.payroll_year, p.net_salary, p.status, p.created_at
             FROM tblpayroll p
             WHERE p.emp_id = ?
             ORDER BY p.payroll_year DESC, p.payroll_month DESC";

$allStmt = mysqli_prepare($conn, $allQuery);
mysqli_stmt_bind_param($allStmt, 'i', $userId);
mysqli_stmt_execute($allStmt);
$allResult = mysqli_stmt_get_result($allStmt);

$allData = [];
while ($row = mysqli_fetch_assoc($allResult)) {
    $allData[] = $row;
}

mysqli_stmt_close($allStmt);

// Return comprehensive debug info
echo json_encode([
    'success' => true,
    'user_id' => $userId,
    'user_role' => $userRole,
    'approved_payslips' => $data,
    'approved_count' => count($data),
    'all_payslips' => $allData,
    'total_count' => count($allData),
    'message' => count($data) > 0 
        ? 'Found ' . count($data) . ' approved payslip(s)' 
        : 'No approved payslips found. Total records: ' . count($allData)
]);

mysqli_close($conn);
?>

