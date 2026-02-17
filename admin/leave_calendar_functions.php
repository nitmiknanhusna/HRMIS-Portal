<?php
session_start();
include('../includes/config.php');

// Check if the user is logged in and has proper role
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit();
}

$userRole = $_SESSION['srole'];
if ($userRole !== 'Manager' && $userRole !== 'Admin') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit();
}

// Fetch all leaves for calendar
if (isset($_POST['action']) && $_POST['action'] === 'fetch-leaves') {
    $start = isset($_POST['start']) ? $_POST['start'] : null;
    $end = isset($_POST['end']) ? $_POST['end'] : null;
    
    $query = "SELECT l.id, l.leave_type_id, l.from_date, l.to_date, l.leave_status, l.requested_days,
                     e.first_name, e.last_name, e.middle_name,
                     lt.leave_type
              FROM tblleave l
              INNER JOIN tblemployees e ON l.empid = e.emp_id
              INNER JOIN tblleavetype lt ON l.leave_type_id = lt.id";
    
    if ($start && $end) {
        $query .= " WHERE l.from_date <= ? AND l.to_date >= ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $end, $start);
    } else {
        $stmt = mysqli_prepare($conn, $query);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $events = [];
    
    while ($row = mysqli_fetch_assoc($result)) {
        $employeeName = trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']);
        $leaveType = $row['leave_type'];
        $status = $row['leave_status'];
        
        // Determine color based on status
        $className = '';
        switch ($status) {
            case 0: // Pending
                $className = 'leave-status-pending';
                $statusText = 'Pending';
                break;
            case 1: // Approved
                $className = 'leave-status-approved';
                $statusText = 'Approved';
                break;
            case 2: // Rejected
                $className = 'leave-status-rejected';
                $statusText = 'Rejected';
                break;
            case 3: // Recalled
                $className = 'leave-status-recalled';
                $statusText = 'Recalled';
                break;
            default:
                $className = 'leave-status-pending';
                $statusText = 'Unknown';
        }
        
        // Add one day to end date for FullCalendar (exclusive end date)
        $endDate = date('Y-m-d', strtotime($row['to_date'] . ' +1 day'));
        
        $events[] = [
            'id' => $row['id'],
            'title' => $employeeName . ' - ' . $leaveType . ' (' . $statusText . ')',
            'start' => $row['from_date'],
            'end' => $endDate,
            'className' => $className,
            'allDay' => true
        ];
    }
    
    echo json_encode(['status' => 'success', 'events' => $events]);
    exit();
}

// Get leave details
if (isset($_POST['action']) && $_POST['action'] === 'get-leave-details') {
    $leaveId = $_POST['id'];
    
    $query = "SELECT l.*, 
                     e.first_name, e.last_name, e.middle_name, e.staff_id,
                     lt.leave_type
              FROM tblleave l
              INNER JOIN tblemployees e ON l.empid = e.emp_id
              INNER JOIN tblleavetype lt ON l.leave_type_id = lt.id
              WHERE l.id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $leaveId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $employeeName = trim($row['first_name'] . ' ' . $row['middle_name'] . ' ' . $row['last_name']) . ' (' . $row['staff_id'] . ')';
        
        $leaveData = [
            'id' => $row['id'],
            'employee_name' => $employeeName,
            'leave_type' => $row['leave_type'],
            'from_date' => date('F d, Y', strtotime($row['from_date'])),
            'to_date' => date('F d, Y', strtotime($row['to_date'])),
            'requested_days' => $row['requested_days'],
            'leave_status' => $row['leave_status'],
            'remarks' => $row['remarks'],
            'created_date' => date('F d, Y h:i A', strtotime($row['created_date'])),
            'sick_file' => $row['sick_file']
        ];
        
        echo json_encode(['status' => 'success', 'leave' => $leaveData]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Leave not found']);
    }
    exit();
}

// If no valid action
echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
exit();
?>

