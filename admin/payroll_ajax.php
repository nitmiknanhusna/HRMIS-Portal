<?php
include('../includes/config.php');
include('../includes/session.php');
include('../includes/notification_functions.php');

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
        loadPayrollRecords();
        break;

    case 'process':
        processPayroll();
        break;

    case 'details':
        getPayrollDetails();
        break;

    case 'approve':
        approvePayroll();
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}

function loadPayrollRecords() {
    global $conn;

    $month = $_POST['month'] ?? '';
    $year = $_POST['year'] ?? '';

    $whereClause = '';
    $params = [];
    $types = '';

    if (!empty($month) && !empty($year)) {
        $whereClause = 'WHERE p.payroll_month = ? AND p.payroll_year = ?';
        $params = [$month, $year];
        $types = 'ii';
    }

    $query = "SELECT p.*, CONCAT(e.first_name, ' ', e.last_name, ' (', e.staff_id, ')') as employee_name,
              d.department_name
              FROM tblpayroll p
              JOIN tblemployees e ON p.emp_id = e.emp_id
              LEFT JOIN tbldepartments d ON e.department = d.id
              $whereClause
              ORDER BY e.first_name, e.last_name, p.payroll_year DESC, p.payroll_month DESC";

    $stmt = mysqli_prepare($conn, $query);

    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    mysqli_stmt_close($stmt);
    echo json_encode(['success' => true, 'data' => $data]);
}

function processPayroll() {
    global $conn;

    $month = (int)($_POST['month'] ?? 0);
    $year = (int)($_POST['year'] ?? 0);
    $processedBy = $_SESSION['slogin'];

    if (!$month || !$year) {
        echo json_encode(['success' => false, 'message' => 'Month and year are required']);
        return;
    }

    // Get all employees with salary structures
    $query = "SELECT e.emp_id, e.first_name, e.last_name, e.staff_id, e.department, e.designation,
              ss.basic_salary, ss.house_allowance, ss.transport_allowance, ss.medical_allowance,
              ss.other_allowances, ss.provident_fund, ss.tax_deduction, ss.other_deductions,
              ss.task_incentive_rate
              FROM tblemployees e
              JOIN tblsalarystructure ss ON e.emp_id = ss.emp_id
              WHERE e.lock_unlock = 0"; // Only active employees

    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
        return;
    }

    $processedCount = 0;
    $errors = [];

    while ($employee = mysqli_fetch_assoc($result)) {
        try {
            // Calculate attendance for the month
            $attendanceData = calculateAttendance($employee['emp_id'], $month, $year);

            // Calculate leave deductions
            $leaveDeduction = calculateLeaveDeductions($employee['emp_id'], $month, $year, $employee['basic_salary']);

            // Calculate task incentives
            $taskIncentives = calculateTaskIncentives($employee['emp_id'], $month, $year, $employee['task_incentive_rate']);

            // Calculate totals
            $totalAllowances = ($employee['house_allowance'] + $employee['transport_allowance'] +
                              $employee['medical_allowance'] + $employee['other_allowances']);

            $totalDeductions = ($employee['provident_fund'] + $employee['tax_deduction'] +
                              $employee['other_deductions'] + $leaveDeduction);

            $grossSalary = $employee['basic_salary'] + $totalAllowances + $taskIncentives;
            $netSalary = $grossSalary - $totalDeductions;

            // Check if payroll already exists
            $checkQuery = "SELECT id FROM tblpayroll WHERE emp_id = ? AND payroll_month = ? AND payroll_year = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, 'iii', $employee['emp_id'], $month, $year);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);

            if (mysqli_num_rows($checkResult) > 0) {
                // Update existing payroll
                $existing = mysqli_fetch_assoc($checkResult);
                $updateQuery = "UPDATE tblpayroll SET
                    basic_salary = ?, total_allowances = ?, total_deductions = ?, task_incentives = ?,
                    leave_deductions = ?, gross_salary = ?, net_salary = ?, working_days = ?,
                    present_days = ?, absent_days = ?, leave_days = ?, processed_by = ?,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?";
                $updateStmt = mysqli_prepare($conn, $updateQuery);
                mysqli_stmt_bind_param($updateStmt, 'ddddddddddddi',
                    $employee['basic_salary'], $totalAllowances, $totalDeductions, $taskIncentives,
                    $leaveDeduction, $grossSalary, $netSalary, $attendanceData['working_days'],
                    $attendanceData['present_days'], $attendanceData['absent_days'], $attendanceData['leave_days'],
                    $processedBy, $existing['id']
                );
                mysqli_stmt_execute($updateStmt);
                mysqli_stmt_close($updateStmt);
            } else {
                // Insert new payroll record
                $insertQuery = "INSERT INTO tblpayroll
                    (emp_id, payroll_month, payroll_year, basic_salary, total_allowances, total_deductions,
                     task_incentives, leave_deductions, gross_salary, net_salary, working_days,
                     present_days, absent_days, leave_days, status, processed_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'draft', ?)";
                $insertStmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param($insertStmt, 'iiidddddddddddd',
                    $employee['emp_id'], $month, $year, $employee['basic_salary'], $totalAllowances,
                    $totalDeductions, $taskIncentives, $leaveDeduction, $grossSalary, $netSalary,
                    $attendanceData['working_days'], $attendanceData['present_days'],
                    $attendanceData['absent_days'], $attendanceData['leave_days'], $processedBy
                );
                mysqli_stmt_execute($insertStmt);
                mysqli_stmt_close($insertStmt);
            }

            mysqli_stmt_close($checkStmt);
            $processedCount++;

        } catch (Exception $e) {
            $errors[] = "Error processing {$employee['first_name']} {$employee['last_name']}: " . $e->getMessage();
        }
    }

    mysqli_free_result($result);

    if (count($errors) > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Payroll processing completed with errors. Processed: ' . $processedCount . ' employees.',
            'errors' => $errors
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => "Payroll processed successfully for $processedCount employees"
        ]);
    }
}

function calculateAttendance($empId, $month, $year) {
    global $conn;

    // Get working days in the month (assuming 30 days for simplicity, but you can make this more sophisticated)
    $workingDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);

    // Count present days from attendance table
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = sprintf('%04d-%02d-%02d', $year, $month, cal_days_in_month(CAL_GREGORIAN, $month, $year));

    $query = "SELECT COUNT(*) as present_days FROM tblattendance
              WHERE staff_id = (SELECT staff_id FROM tblemployees WHERE emp_id = ?)
              AND date BETWEEN ? AND ?
              AND status = 'Present'";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'iss', $empId, $startDate, $endDate);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $presentDays = mysqli_fetch_assoc($result)['present_days'];
    mysqli_stmt_close($stmt);

    // Count approved leave days
    $leaveQuery = "SELECT SUM(requested_days) as leave_days FROM tblleave
                   WHERE empid = ? AND leave_status = 1
                   AND ((from_date BETWEEN ? AND ?) OR (to_date BETWEEN ? AND ?))";

    $leaveStmt = mysqli_prepare($conn, $leaveQuery);
    mysqli_stmt_bind_param($leaveStmt, 'issss', $empId, $startDate, $endDate, $startDate, $endDate);
    mysqli_stmt_execute($leaveStmt);
    $leaveResult = mysqli_stmt_get_result($leaveStmt);
    $leaveDays = (float) mysqli_fetch_assoc($leaveResult)['leave_days'];
    mysqli_stmt_close($leaveStmt);

    $absentDays = $workingDays - $presentDays - $leaveDays;

    return [
        'working_days' => $workingDays,
        'present_days' => $presentDays,
        'absent_days' => max(0, $absentDays),
        'leave_days' => $leaveDays
    ];
}

function calculateLeaveDeductions($empId, $month, $year, $basicSalary) {
    global $conn;

    // Calculate unpaid leave days for the month
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = sprintf('%04d-%02d-%02d', $year, $month, cal_days_in_month(CAL_GREGORIAN, $month, $year));

    $query = "SELECT SUM(requested_days) as unpaid_days FROM tblleave l
              JOIN tblleavetype lt ON l.leave_type_id = lt.id
              WHERE l.empid = ? AND l.leave_status = 1 AND lt.leave_type = 'Unpaid Leave'
              AND ((l.from_date BETWEEN ? AND ?) OR (l.to_date BETWEEN ? AND ?))";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'issss', $empId, $startDate, $endDate, $startDate, $endDate);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $unpaidDays = (float) mysqli_fetch_assoc($result)['unpaid_days'];
    mysqli_stmt_close($stmt);

    // Calculate daily rate and deduction
    $workingDays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
    $dailyRate = $basicSalary / $workingDays;

    return $unpaidDays * $dailyRate;
}

function calculateTaskIncentives($empId, $month, $year, $incentiveRate) {
    global $conn;

    if ($incentiveRate <= 0) {
        return 0;
    }

    // Count completed tasks for the month
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = sprintf('%04d-%02d-%02d', $year, $month, cal_days_in_month(CAL_GREGORIAN, $month, $year));

    $query = "SELECT COUNT(*) as completed_tasks FROM tbltask
              WHERE assigned_to = ? AND status = 'Completed'
              AND due_date BETWEEN ? AND ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'iss', $empId, $startDate, $endDate);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $completedTasks = mysqli_fetch_assoc($result)['completed_tasks'];
    mysqli_stmt_close($stmt);

    return $completedTasks * $incentiveRate;
}

function getPayrollDetails() {
    global $conn;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Payroll ID is required']);
        return;
    }

    $query = "SELECT p.*, e.first_name, e.last_name, e.staff_id, e.designation,
              d.department_name, ss.house_allowance, ss.transport_allowance,
              ss.medical_allowance, ss.other_allowances, ss.provident_fund,
              ss.tax_deduction, ss.other_deductions
              FROM tblpayroll p
              JOIN tblemployees e ON p.emp_id = e.emp_id
              LEFT JOIN tbldepartments d ON e.department = d.id
              LEFT JOIN tblsalarystructure ss ON p.emp_id = ss.emp_id
              WHERE p.id = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $row['employee_name'] = $row['first_name'] . ' ' . $row['last_name'];
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Payroll record not found']);
    }

    mysqli_stmt_close($stmt);
}

function approvePayroll() {
    global $conn;

    $id = $_POST['id'] ?? '';
    $approvedBy = $_SESSION['slogin'];

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Payroll ID is required']);
        return;
    }

    // Update payroll status
    $query = "UPDATE tblpayroll SET
              status = 'approved', approved_by = ?, approved_at = CURRENT_TIMESTAMP
              WHERE id = ? AND LOWER(status) IN ('draft', 'pending_approval')";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $approvedBy, $id);

    if (mysqli_stmt_execute($stmt)) {
        $affectedRows = mysqli_stmt_affected_rows($stmt);
        if ($affectedRows > 0) {
            // Send notification to employee
            $payrollQuery = "SELECT p.*, e.first_name, e.last_name, e.email_id
                           FROM tblpayroll p
                           JOIN tblemployees e ON p.emp_id = e.emp_id
                           WHERE p.id = ?";
            $payrollStmt = mysqli_prepare($conn, $payrollQuery);
            mysqli_stmt_bind_param($payrollStmt, 'i', $id);
            mysqli_stmt_execute($payrollStmt);
            $payrollResult = mysqli_stmt_get_result($payrollStmt);
            $payrollData = mysqli_fetch_assoc($payrollResult);

            if ($payrollData) {
                $monthName = date('F', mktime(0, 0, 0, $payrollData['payroll_month'], 1));
                createNotification(
                    $payrollData['emp_id'],
                    $approvedBy,
                    'payroll_approved',
                    'Payroll Approved',
                    "Your payroll for {$monthName} {$payrollData['payroll_year']} has been approved. Net Salary: RM " . number_format($payrollData['net_salary'], 2),
                    'payroll_view.php'
                );
            }

            mysqli_stmt_close($payrollStmt);
            echo json_encode(['success' => true, 'message' => 'Payroll approved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Payroll not found or already approved']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to approve payroll: ' . mysqli_error($conn)]);
    }

    mysqli_stmt_close($stmt);
}
?>
