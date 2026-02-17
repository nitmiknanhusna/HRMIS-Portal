<?php
/**
 * Create Retroactive Notifications for Existing Leave Applications
 * 
 * This script creates notifications for all existing pending leave applications
 * that were submitted before the notification system was implemented.
 * 
 * Run this script ONCE to populate notifications for historical data.
 */

// Include database connection
include('../includes/config.php');
include('../includes/notification_functions.php');

// Set execution time limit for large datasets
set_time_limit(300); // 5 minutes

echo "<!DOCTYPE html>
<html>
<head>
    <title>Create Retroactive Notifications</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #01a9ac; border-bottom: 3px solid #01a9ac; padding-bottom: 10px; }
        .success { color: #28a745; padding: 10px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px; margin: 10px 0; }
        .error { color: #dc3545; padding: 10px; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 4px; margin: 10px 0; }
        .info { color: #004085; padding: 10px; background: #cce5ff; border: 1px solid #b8daff; border-radius: 4px; margin: 10px 0; }
        .warning { color: #856404; padding: 10px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 4px; margin: 10px 0; }
        .stats { background: #f8f9fa; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .stats table { width: 100%; border-collapse: collapse; }
        .stats td { padding: 8px; border-bottom: 1px solid #dee2e6; }
        .stats td:first-child { font-weight: bold; width: 200px; }
        .btn { display: inline-block; padding: 10px 20px; background: #01a9ac; color: white; text-decoration: none; border-radius: 4px; margin-top: 20px; }
        .btn:hover { background: #018a8d; }
    </style>
</head>
<body>
<div class='container'>
<h1>🔔 Create Retroactive Notifications</h1>";

// Initialize counters
$totalPendingLeaves = 0;
$notificationsCreated = 0;
$notificationsSkipped = 0;
$errors = 0;

echo "<div class='info'><strong>Starting process...</strong> Creating notifications for existing pending leave applications.</div>";

// Get all pending leave applications that don't have notifications yet
$query = "SELECT 
            l.id,
            l.empid,
            l.leave_type_id,
            l.from_date,
            l.to_date,
            l.posting_date,
            CONCAT(e.first_name, ' ', IFNULL(e.middle_name, ''), ' ', e.last_name) AS employee_name,
            lt.leave_type,
            e.supervisor_id
          FROM tblleave l
          JOIN tblemployees e ON l.empid = e.emp_id
          JOIN tblleavetype lt ON l.leave_type_id = lt.id
          WHERE l.leave_status = 0
          ORDER BY l.posting_date DESC";

$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<div class='error'><strong>Database Error:</strong> " . mysqli_error($conn) . "</div>";
    exit;
}

$totalPendingLeaves = mysqli_num_rows($result);

echo "<div class='info'><strong>Found {$totalPendingLeaves} pending leave applications.</strong></div>";

if ($totalPendingLeaves == 0) {
    echo "<div class='warning'><strong>No pending leave applications found.</strong> All leave applications have been processed or no leaves exist in the system.</div>";
} else {
    echo "<div class='stats'>
            <h3>Processing Leave Applications...</h3>
          </div>";

    // Process each pending leave
    while ($row = mysqli_fetch_assoc($result)) {
        $leaveId = $row['id'];
        $empId = $row['empid'];
        $employeeName = $row['employee_name'];
        $leaveType = $row['leave_type'];
        $fromDate = $row['from_date'];
        $toDate = $row['to_date'];
        $supervisorId = $row['supervisor_id'];

        // Check if notification already exists for this leave
        $checkQuery = "SELECT COUNT(*) as count FROM tblnotifications 
                       WHERE notification_type = 'leave_applied' 
                       AND sender_id = ? 
                       AND message LIKE ?";
        $checkStmt = mysqli_prepare($conn, $checkQuery);
        $messagePattern = "%{$employeeName}%{$leaveType}%" . date('M d, Y', strtotime($fromDate)) . "%";
        mysqli_stmt_bind_param($checkStmt, 'is', $empId, $messagePattern);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        $checkRow = mysqli_fetch_assoc($checkResult);

        if ($checkRow['count'] > 0) {
            // Notification already exists, skip
            $notificationsSkipped++;
            echo "<div style='padding: 5px; color: #666;'>⏭️ Skipped: {$employeeName} - {$leaveType} (notification already exists)</div>";
            continue;
        }

        // Create notification message
        $notificationTitle = "New Leave Application";
        $notificationMessage = "{$employeeName} has applied for {$leaveType} from " . 
                              date('M d, Y', strtotime($fromDate)) . " to " . 
                              date('M d, Y', strtotime($toDate));
        $notificationLink = "leave_request.php";

        $createdCount = 0;

        // Create notification for supervisor (if exists)
        if ($supervisorId) {
            $result1 = createNotification($supervisorId, $empId, 'leave_applied', $notificationTitle, $notificationMessage, $notificationLink);
            if ($result1) {
                $createdCount++;
            }
        }

        // Create notification for all admins
        $adminQuery = "SELECT emp_id FROM tblemployees WHERE role = 'Admin'";
        $adminResult = mysqli_query($conn, $adminQuery);
        
        while ($adminRow = mysqli_fetch_assoc($adminResult)) {
            // Don't duplicate if supervisor is admin
            if (!$supervisorId || $adminRow['emp_id'] != $supervisorId) {
                $result2 = createNotification($adminRow['emp_id'], $empId, 'leave_applied', $notificationTitle, $notificationMessage, $notificationLink);
                if ($result2) {
                    $createdCount++;
                }
            }
        }

        if ($createdCount > 0) {
            $notificationsCreated += $createdCount;
            echo "<div class='success'>✅ Created {$createdCount} notification(s) for: {$employeeName} - {$leaveType}</div>";
        } else {
            $errors++;
            echo "<div class='error'>❌ Failed to create notification for: {$employeeName} - {$leaveType}</div>";
        }
    }
}

// Display final statistics
echo "<div class='stats'>
        <h3>📊 Final Statistics</h3>
        <table>
            <tr>
                <td>Total Pending Leaves Found:</td>
                <td><strong>{$totalPendingLeaves}</strong></td>
            </tr>
            <tr>
                <td>Notifications Created:</td>
                <td><strong style='color: #28a745;'>{$notificationsCreated}</strong></td>
            </tr>
            <tr>
                <td>Notifications Skipped (Already Exist):</td>
                <td><strong style='color: #ffc107;'>{$notificationsSkipped}</strong></td>
            </tr>
            <tr>
                <td>Errors:</td>
                <td><strong style='color: #dc3545;'>{$errors}</strong></td>
            </tr>
        </table>
      </div>";

if ($notificationsCreated > 0) {
    echo "<div class='success'>
            <h3>✅ Success!</h3>
            <p><strong>{$notificationsCreated} notifications have been created successfully!</strong></p>
            <p>Admins will now see notifications for all existing pending leave applications.</p>
          </div>";
} else if ($notificationsSkipped > 0) {
    echo "<div class='warning'>
            <h3>⚠️ All Notifications Already Exist</h3>
            <p>All pending leave applications already have notifications. No new notifications were created.</p>
          </div>";
} else {
    echo "<div class='info'>
            <h3>ℹ️ No Action Needed</h3>
            <p>No pending leave applications found or all notifications already exist.</p>
          </div>";
}

echo "<div style='margin-top: 30px; padding-top: 20px; border-top: 2px solid #dee2e6;'>
        <p><strong>Next Steps:</strong></p>
        <ul>
            <li>Login as Admin to see the notifications</li>
            <li>Check the notification bell (top-right corner)</li>
            <li>This script can be run again safely - it won't create duplicate notifications</li>
        </ul>
        <a href='../admin/index.php' class='btn'>Go to Admin Dashboard</a>
      </div>";

echo "</div>
</body>
</html>";

// Close database connection
mysqli_close($conn);
?>

