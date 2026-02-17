<?php
// Diagnostic script to check payslip data
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/config.php');
include('../includes/session.php');

// Check if user is logged in and has staff role
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    die('Error: Not logged in. Please <a href="../index.php">login</a> first.');
}

$userRole = $_SESSION['srole'];
if ($userRole !== 'Staff') {
    die('Error: This page is only accessible to Staff members.');
}

$userId = $_SESSION['slogin'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payslip Data Diagnostic</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4680ff; padding-bottom: 10px; }
        h2 { color: #4680ff; margin-top: 30px; }
        .info-box { background: #e3f2fd; padding: 15px; border-left: 4px solid #2196f3; margin: 20px 0; }
        .success-box { background: #d4edda; padding: 15px; border-left: 4px solid #28a745; margin: 20px 0; }
        .warning-box { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
        .error-box { background: #f8d7da; padding: 15px; border-left: 4px solid #dc3545; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border: 1px solid #ddd; }
        th { background: #4680ff; color: white; font-weight: bold; }
        tr:nth-child(even) { background: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-success { background: #28a745; color: white; }
        .badge-primary { background: #007bff; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-info { background: #17a2b8; color: white; }
        .btn { display: inline-block; padding: 10px 20px; margin: 5px; background: #4680ff; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #3567d6; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Payslip Data Diagnostic</h1>
        
        <div class="info-box">
            <strong>Session Information:</strong><br>
            User ID: <strong><?php echo htmlspecialchars($userId); ?></strong><br>
            Role: <strong><?php echo htmlspecialchars($userRole); ?></strong>
        </div>

        <?php
        // Check all payroll records for this user
        $allQuery = "SELECT p.*, e.first_name, e.last_name, e.staff_id
                     FROM tblpayroll p
                     LEFT JOIN tblemployees e ON p.emp_id = e.emp_id
                     WHERE p.emp_id = ?
                     ORDER BY p.payroll_year DESC, p.payroll_month DESC";

        $stmt = mysqli_prepare($conn, $allQuery);
        mysqli_stmt_bind_param($stmt, 'i', $userId);
        mysqli_stmt_execute($stmt);
        $allResult = mysqli_stmt_get_result($stmt);
        $totalCount = mysqli_num_rows($allResult);

        echo "<h2>📊 All Payroll Records</h2>";
        echo "<p>Total payroll records found: <strong>$totalCount</strong></p>";

        if ($totalCount == 0) {
            echo '<div class="warning-box">';
            echo '<h3>⚠️ No Payroll Records Found</h3>';
            echo '<p>There are no payroll records in the system for your account.</p>';
            echo '<p><strong>Possible reasons:</strong></p>';
            echo '<ul>';
            echo '<li>Payroll has not been processed yet for any month</li>';
            echo '<li>Your salary structure has not been set up</li>';
            echo '<li>The administrator needs to process payroll first</li>';
            echo '</ul>';
            echo '<p><strong>What to do:</strong> Contact your HR administrator to set up your salary structure and process payroll.</p>';
            echo '</div>';
        } else {
            $monthNames = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ];

            echo '<table>';
            echo '<tr>';
            echo '<th>ID</th><th>Period</th><th>Net Salary</th><th>Status</th><th>Can Download?</th><th>Action</th>';
            echo '</tr>';

            $approvedCount = 0;
            while ($row = mysqli_fetch_assoc($allResult)) {
                $month = $monthNames[$row['payroll_month']] ?? $row['payroll_month'];
                $status = $row['status'];
                $statusLower = strtolower($status);
                $canDownload = ($statusLower == 'approved' || $statusLower == 'paid');
                
                if ($canDownload) {
                    $approvedCount++;
                }

                // Status badge
                $badgeClass = 'badge-warning';
                if ($statusLower == 'approved') $badgeClass = 'badge-success';
                elseif ($statusLower == 'paid') $badgeClass = 'badge-primary';
                elseif ($statusLower == 'pending_approval') $badgeClass = 'badge-info';

                echo '<tr>';
                echo "<td>{$row['id']}</td>";
                echo "<td>$month {$row['payroll_year']}</td>";
                echo "<td>RM " . number_format($row['net_salary'], 2) . "</td>";
                echo "<td><span class='badge $badgeClass'>$status</span></td>";
                echo "<td>" . ($canDownload ? '✅ Yes' : '❌ No') . "</td>";
                echo "<td>";
                if ($canDownload) {
                    echo "<a href='download_payslip.php?payroll_id={$row['id']}' target='_blank' class='btn'>Download</a>";
                } else {
                    echo "<span style='color: #999;'>Not available</span>";
                }
                echo "</td>";
                echo '</tr>';
            }

            echo '</table>';

            // Summary
            echo "<h2>📈 Summary</h2>";
            if ($approvedCount > 0) {
                echo '<div class="success-box">';
                echo "<h3>✅ Good News!</h3>";
                echo "<p>You have <strong>$approvedCount</strong> approved payslip(s) available for download.</p>";
                echo "<p>These payslips should appear in the <a href='payslips.php'>My Payslips</a> page.</p>";
                echo '</div>';
            } else {
                echo '<div class="warning-box">';
                echo "<h3>⚠️ No Approved Payslips</h3>";
                echo "<p>You have $totalCount payroll record(s), but none are approved yet.</p>";
                echo "<p><strong>Status breakdown:</strong> Only payslips with status 'approved' or 'paid' can be downloaded.</p>";
                echo "<p><strong>What to do:</strong> Wait for your administrator to approve the payroll records.</p>";
                echo '</div>';
            }
        }

        mysqli_stmt_close($stmt);
        ?>

        <h2>🔗 Quick Links</h2>
        <a href="payslips.php" class="btn">Go to My Payslips</a>
        <a href="payroll_view.php" class="btn">View Payroll History</a>
        <a href="../staff/index.php" class="btn">Back to Dashboard</a>

    </div>
</body>
</html>
<?php
mysqli_close($conn);
?>

