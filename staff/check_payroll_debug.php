<?php
// Debug script to check payroll data
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../includes/config.php');

// Check if user is logged in
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    die('Please login first');
}

$userId = $_SESSION['slogin'];
$userRole = $_SESSION['srole'];

echo "<h2>Payroll Debug Information</h2>";
echo "<p><strong>User ID:</strong> $userId</p>";
echo "<p><strong>User Role:</strong> $userRole</p>";
echo "<hr>";

// Check if tblpayroll table exists
$tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'tblpayroll'");
if (mysqli_num_rows($tableCheck) == 0) {
    echo "<p style='color: red;'><strong>ERROR:</strong> Table 'tblpayroll' does not exist!</p>";
    echo "<p>The payroll tables need to be created. Run the setup script first.</p>";
    exit();
}
echo "<p style='color: green;'>✓ Table 'tblpayroll' exists</p>";

// Check all payroll records for this user
$query = "SELECT p.*, e.first_name, e.last_name, e.staff_id
          FROM tblpayroll p
          LEFT JOIN tblemployees e ON p.emp_id = e.emp_id
          WHERE p.emp_id = ?
          ORDER BY p.payroll_year DESC, p.payroll_month DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$count = mysqli_num_rows($result);

echo "<h3>Total Payroll Records: $count</h3>";

if ($count == 0) {
    echo "<p style='color: orange;'><strong>No payroll records found for your account.</strong></p>";
    echo "<p>Possible reasons:</p>";
    echo "<ul>";
    echo "<li>No payroll has been generated for you yet</li>";
    echo "<li>Admin needs to create salary structure and generate payroll</li>";
    echo "<li>Your employee ID might not match the payroll records</li>";
    echo "</ul>";
} else {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #4680ff; color: white;'>";
    echo "<th>ID</th><th>Employee</th><th>Month</th><th>Year</th><th>Net Salary</th><th>Status</th><th>Created</th><th>Can Download?</th>";
    echo "</tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
        ];
        
        $month = $monthNames[$row['payroll_month']] ?? $row['payroll_month'];
        $status = $row['status'];
        $statusLower = strtolower($status);
        $canDownload = ($statusLower == 'approved' || $statusLower == 'paid') ? 'YES ✓' : 'NO ✗';
        $rowColor = ($statusLower == 'approved' || $statusLower == 'paid') ? '#d4edda' : '#fff3cd';
        
        echo "<tr style='background: $rowColor;'>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['first_name']} {$row['last_name']} ({$row['staff_id']})</td>";
        echo "<td>$month</td>";
        echo "<td>{$row['payroll_year']}</td>";
        echo "<td>RM " . number_format($row['net_salary'], 2) . "</td>";
        echo "<td><strong>$status</strong> (lowercase: $statusLower)</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "<td><strong>$canDownload</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>Download Test</h3>";
    echo "<p>Click the buttons below to test downloading payslips:</p>";
    
    // Reset result pointer
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $statusLower = strtolower($row['status']);
        if ($statusLower == 'approved' || $statusLower == 'paid') {
            $monthNames = [
                1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
            ];
            $month = $monthNames[$row['payroll_month']] ?? $row['payroll_month'];
            
            echo "<a href='download_payslip.php?payroll_id={$row['id']}' target='_blank' style='display: inline-block; margin: 5px; padding: 10px 20px; background: #4680ff; color: white; text-decoration: none; border-radius: 5px;'>";
            echo "Download $month {$row['payroll_year']} Payslip";
            echo "</a>";
        }
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<hr>";
echo "<p><a href='payslips.php'>← Back to Download Payslips Page</a></p>";
echo "<p><a href='payroll_view.php'>← Back to My Payroll Page</a></p>";
?>

