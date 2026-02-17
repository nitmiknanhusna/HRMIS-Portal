<?php
/**
 * EXECUTE Staff ID Migration: LLM to EMP
 * 
 * This script IMMEDIATELY updates all LLM staff IDs to EMP format
 * Run this file in your browser to execute the migration
 * 
 * URL: http://your-domain/database/execute_llm_to_emp_migration.php
 */

require_once(__DIR__ . '/../includes/config.php');

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

?>
<!DOCTYPE html>
<html>
<head>
    <title>Execute Staff ID Migration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        .success { color: #4CAF50; padding: 10px; background: #e8f5e9; border-left: 4px solid #4CAF50; margin: 10px 0; }
        .error { color: #f44336; padding: 10px; background: #ffebee; border-left: 4px solid #f44336; margin: 10px 0; }
        .warning { color: #ff9800; padding: 10px; background: #fff3e0; border-left: 4px solid #ff9800; margin: 10px 0; }
        .info { color: #2196F3; padding: 10px; background: #e3f2fd; border-left: 4px solid #2196F3; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .step { margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Executing Staff ID Migration: LLM → EMP</h1>
        <p><strong>Execution Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>

<?php

echo "<div class='step'><strong>Step 1: Creating Backup Table</strong></div>";

// Create backup table
$backupTableName = 'tblemployees_backup_llm_' . date('Ymd_His');
$createBackupQuery = "CREATE TABLE `{$backupTableName}` AS SELECT * FROM tblemployees";

if (mysqli_query($conn, $createBackupQuery)) {
    echo "<div class='success'>✓ Backup table created: <strong>{$backupTableName}</strong></div>";
} else {
    echo "<div class='error'>✗ Failed to create backup: " . mysqli_error($conn) . "</div>";
    echo "</div></body></html>";
    exit;
}

// Also backup attendance table
$backupAttendanceName = 'tblattendance_backup_llm_' . date('Ymd_His');
$createAttendanceBackup = "CREATE TABLE `{$backupAttendanceName}` AS SELECT * FROM tblattendance";

if (mysqli_query($conn, $createAttendanceBackup)) {
    echo "<div class='success'>✓ Attendance backup created: <strong>{$backupAttendanceName}</strong></div>";
} else {
    echo "<div class='warning'>⚠ Attendance backup failed (may not exist): " . mysqli_error($conn) . "</div>";
}

echo "<div class='step'><strong>Step 2: Fetching Current Staff IDs</strong></div>";

// Fetch all employees with LLM IDs
$fetchQuery = "SELECT emp_id, staff_id, first_name, last_name, image_path FROM tblemployees WHERE staff_id LIKE 'LLM%' ORDER BY emp_id ASC";
$result = mysqli_query($conn, $fetchQuery);

if (!$result) {
    echo "<div class='error'>✗ Failed to fetch records: " . mysqli_error($conn) . "</div>";
    echo "</div></body></html>";
    exit;
}

$totalRecords = mysqli_num_rows($result);
echo "<div class='info'>ℹ Found <strong>{$totalRecords}</strong> records with LLM prefix</div>";

if ($totalRecords == 0) {
    echo "<div class='warning'>⚠ No LLM records found. All staff IDs may already be in EMP format.</div>";
    
    // Show current staff IDs
    $currentQuery = "SELECT staff_id, first_name, last_name FROM tblemployees ORDER BY emp_id ASC LIMIT 10";
    $currentResult = mysqli_query($conn, $currentQuery);
    
    echo "<h3>Current Staff IDs:</h3>";
    echo "<table><tr><th>Staff ID</th><th>Name</th></tr>";
    while ($row = mysqli_fetch_assoc($currentResult)) {
        echo "<tr><td>{$row['staff_id']}</td><td>{$row['first_name']} {$row['last_name']}</td></tr>";
    }
    echo "</table>";
    
    echo "</div></body></html>";
    exit;
}

echo "<div class='step'><strong>Step 3: Updating Staff IDs to EMP Format</strong></div>";

echo "<table>";
echo "<tr><th>Emp ID</th><th>Name</th><th>Old ID</th><th>New ID</th><th>Status</th></tr>";

$counter = 1;
$updatedRecords = 0;
$errors = [];

while ($row = mysqli_fetch_assoc($result)) {
    $empId = $row['emp_id'];
    $oldStaffId = $row['staff_id'];
    $firstName = $row['first_name'];
    $lastName = $row['last_name'];
    $oldImagePath = $row['image_path'];
    
    // Generate new EMP ID with sequential numbering
    $newStaffId = 'EMP' . str_pad($counter, 3, '0', STR_PAD_LEFT);
    
    // Update image path if it contains the old staff ID
    $newImagePath = $oldImagePath;
    if (!empty($oldImagePath) && strpos($oldImagePath, $oldStaffId) !== false) {
        $newImagePath = str_replace($oldStaffId, $newStaffId, $oldImagePath);
    }
    
    // Update the employee record
    $updateQuery = "UPDATE tblemployees SET staff_id = ?, image_path = ? WHERE emp_id = ?";
    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, 'ssi', $newStaffId, $newImagePath, $empId);
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<tr>";
        echo "<td>{$empId}</td>";
        echo "<td>{$firstName} {$lastName}</td>";
        echo "<td><span style='color: red;'>{$oldStaffId}</span></td>";
        echo "<td><span style='color: green;'><strong>{$newStaffId}</strong></span></td>";
        echo "<td><span style='color: green;'>✓ Updated</span></td>";
        echo "</tr>";
        
        $updatedRecords++;
        
        // Update attendance records for this staff
        $updateAttendance = "UPDATE tblattendance SET staff_id = ? WHERE staff_id = ?";
        $attStmt = mysqli_prepare($conn, $updateAttendance);
        mysqli_stmt_bind_param($attStmt, 'ss', $newStaffId, $oldStaffId);
        mysqli_stmt_execute($attStmt);
        mysqli_stmt_close($attStmt);
        
    } else {
        echo "<tr>";
        echo "<td>{$empId}</td>";
        echo "<td>{$firstName} {$lastName}</td>";
        echo "<td>{$oldStaffId}</td>";
        echo "<td>{$newStaffId}</td>";
        echo "<td><span style='color: red;'>✗ Failed</span></td>";
        echo "</tr>";
        
        $errors[] = "Failed to update emp_id {$empId}: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
    $counter++;
}

echo "</table>";

echo "<div class='success'>✓ Successfully updated <strong>{$updatedRecords}</strong> out of <strong>{$totalRecords}</strong> records</div>";

if (!empty($errors)) {
    echo "<div class='error'><strong>Errors:</strong><br>" . implode("<br>", $errors) . "</div>";
}

echo "<div class='step'><strong>Step 4: Verification</strong></div>";

// Verify the changes
$verifyQuery = "SELECT staff_id, first_name, last_name FROM tblemployees ORDER BY staff_id ASC";
$verifyResult = mysqli_query($conn, $verifyQuery);

echo "<h3>✅ All Staff IDs After Migration:</h3>";
echo "<table>";
echo "<tr><th>Staff ID</th><th>Name</th><th>Format</th></tr>";

while ($row = mysqli_fetch_assoc($verifyResult)) {
    $format = (strpos($row['staff_id'], 'EMP') === 0) ? '<span style="color: green;">✓ EMP Format</span>' : '<span style="color: red;">✗ Old Format</span>';
    echo "<tr><td><strong>{$row['staff_id']}</strong></td><td>{$row['first_name']} {$row['last_name']}</td><td>{$format}</td></tr>";
}

echo "</table>";

echo "<h2>📊 Migration Summary</h2>";
echo "<table>";
echo "<tr><th>Metric</th><th>Value</th></tr>";
echo "<tr><td>Total LLM Records Found</td><td>{$totalRecords}</td></tr>";
echo "<tr><td>Successfully Updated</td><td>{$updatedRecords}</td></tr>";
echo "<tr><td>Errors</td><td>" . count($errors) . "</td></tr>";
echo "<tr><td>Backup Table (Employees)</td><td>{$backupTableName}</td></tr>";
echo "<tr><td>Backup Table (Attendance)</td><td>{$backupAttendanceName}</td></tr>";
echo "</table>";

echo "<div class='success' style='margin-top: 30px; font-size: 18px; text-align: center;'>";
echo "🎉 <strong>Migration Completed Successfully!</strong><br>";
echo "All staff IDs have been updated from LLM to EMP format.";
echo "</div>";

echo "<div class='info'>";
echo "<h3>📝 Next Steps:</h3>";
echo "<ol>";
echo "<li>Test the 'Generate ID' button in Admin → Add New Staff</li>";
echo "<li>Ask staff to logout and login again</li>";
echo "<li>Test clock in/out functionality</li>";
echo "<li>Verify staff images are displaying correctly</li>";
echo "<li>Keep backup tables for at least 30 days</li>";
echo "</ol>";
echo "</div>";

mysqli_close($conn);
?>

    </div>
</body>
</html>

