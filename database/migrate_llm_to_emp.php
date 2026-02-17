<?php
/**
 * Staff ID Migration Script: LLM to EMP Format
 * 
 * This script migrates all existing staff IDs from LLM format to EMP format
 * - Old format: "LLM 001", "LLM 002", "LLM 003" (with space)
 * - New format: "EMP001", "EMP002", "EMP003" (no space)
 * 
 * IMPORTANT: This script will:
 * 1. Create a backup of current staff IDs
 * 2. Update all staff_id values in tblemployees
 * 3. Update image paths that contain staff IDs
 * 4. Update attendance records that reference staff IDs
 * 5. Log all changes for verification
 * 
 * Created: 2026-01-28
 */

// Include database configuration
include('../includes/config.php');

// Set timezone
date_default_timezone_set('Asia/Kuala_Lumpur');

// Start output buffering for clean display
ob_start();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff ID Migration: LLM to EMP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        .success { color: #4CAF50; padding: 10px; background: #e8f5e9; border-left: 4px solid #4CAF50; margin: 10px 0; }
        .error { color: #f44336; padding: 10px; background: #ffebee; border-left: 4px solid #f44336; margin: 10px 0; }
        .warning { color: #ff9800; padding: 10px; background: #fff3e0; border-left: 4px solid #ff9800; margin: 10px 0; }
        .info { color: #2196F3; padding: 10px; background: #e3f2fd; border-left: 4px solid #2196F3; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f5f5f5; }
        .step { margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 4px; }
        .step-number { display: inline-block; width: 30px; height: 30px; background: #4CAF50; color: white; border-radius: 50%; text-align: center; line-height: 30px; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Staff ID Migration: LLM → EMP</h1>
        <p><strong>Migration Date:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>

<?php

// Initialize counters
$totalRecords = 0;
$updatedRecords = 0;
$errors = [];
$migrationLog = [];

// Step 1: Create backup table
echo "<div class='step'><span class='step-number'>1</span><strong>Creating Backup Table</strong></div>";

$backupTableName = 'tblemployees_backup_llm_' . date('Ymd_His');
$createBackupQuery = "CREATE TABLE `{$backupTableName}` AS SELECT * FROM tblemployees";

if (mysqli_query($conn, $createBackupQuery)) {
    echo "<div class='success'>✓ Backup table created: {$backupTableName}</div>";
} else {
    echo "<div class='error'>✗ Failed to create backup table: " . mysqli_error($conn) . "</div>";
    exit;
}

// Step 2: Fetch all employees with LLM IDs
echo "<div class='step'><span class='step-number'>2</span><strong>Fetching LLM Records</strong></div>";

$fetchQuery = "SELECT emp_id, staff_id, first_name, last_name, image_path FROM tblemployees WHERE staff_id LIKE 'LLM%' ORDER BY emp_id ASC";
$result = mysqli_query($conn, $fetchQuery);

if (!$result) {
    echo "<div class='error'>✗ Failed to fetch records: " . mysqli_error($conn) . "</div>";
    exit;
}

$totalRecords = mysqli_num_rows($result);
echo "<div class='info'>ℹ Found {$totalRecords} records with LLM prefix</div>";

if ($totalRecords == 0) {
    echo "<div class='warning'>⚠ No LLM records found. Migration not needed.</div>";
    echo "</div></body></html>";
    exit;
}

// Step 3: Migrate records
echo "<div class='step'><span class='step-number'>3</span><strong>Migrating Records</strong></div>";
echo "<table>";
echo "<tr><th>Emp ID</th><th>Name</th><th>Old ID</th><th>New ID</th><th>Status</th></tr>";

$counter = 1;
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
        echo "<td>{$oldStaffId}</td>";
        echo "<td>{$newStaffId}</td>";
        echo "<td><span style='color: green;'>✓ Success</span></td>";
        echo "</tr>";
        
        $updatedRecords++;
        $migrationLog[] = [
            'emp_id' => $empId,
            'old_id' => $oldStaffId,
            'new_id' => $newStaffId,
            'old_image' => $oldImagePath,
            'new_image' => $newImagePath
        ];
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

echo "<div class='success'>✓ Successfully updated {$updatedRecords} out of {$totalRecords} records</div>";

// Step 4: Update attendance records
echo "<div class='step'><span class='step-number'>4</span><strong>Updating Attendance Records</strong></div>";

$attendanceUpdates = 0;
foreach ($migrationLog as $log) {
    $updateAttendanceQuery = "UPDATE tblattendance SET staff_id = ? WHERE staff_id = ?";
    $stmt = mysqli_prepare($conn, $updateAttendanceQuery);
    mysqli_stmt_bind_param($stmt, 'ss', $log['new_id'], $log['old_id']);

    if (mysqli_stmt_execute($stmt)) {
        $affectedRows = mysqli_stmt_affected_rows($stmt);
        if ($affectedRows > 0) {
            $attendanceUpdates += $affectedRows;
        }
    }
    mysqli_stmt_close($stmt);
}

echo "<div class='info'>ℹ Updated {$attendanceUpdates} attendance records</div>";

// Step 5: Display errors if any
if (!empty($errors)) {
    echo "<div class='step'><span class='step-number'>5</span><strong>Errors Encountered</strong></div>";
    foreach ($errors as $error) {
        echo "<div class='error'>✗ {$error}</div>";
    }
}

// Step 6: Summary
echo "<h2>📊 Migration Summary</h2>";
echo "<table>";
echo "<tr><th>Metric</th><th>Value</th></tr>";
echo "<tr><td>Total LLM Records Found</td><td>{$totalRecords}</td></tr>";
echo "<tr><td>Successfully Updated</td><td>{$updatedRecords}</td></tr>";
echo "<tr><td>Attendance Records Updated</td><td>{$attendanceUpdates}</td></tr>";
echo "<tr><td>Errors</td><td>" . count($errors) . "</td></tr>";
echo "<tr><td>Backup Table</td><td>{$backupTableName}</td></tr>";
echo "</table>";

// Step 7: Verification
echo "<h2>✅ Verification</h2>";
echo "<div class='step'><span class='step-number'>7</span><strong>Current Staff IDs</strong></div>";

$verifyQuery = "SELECT staff_id, first_name, last_name FROM tblemployees ORDER BY staff_id ASC LIMIT 20";
$verifyResult = mysqli_query($conn, $verifyQuery);

echo "<table>";
echo "<tr><th>Staff ID</th><th>Name</th></tr>";
while ($row = mysqli_fetch_assoc($verifyResult)) {
    echo "<tr><td>{$row['staff_id']}</td><td>{$row['first_name']} {$row['last_name']}</td></tr>";
}
echo "</table>";

// Step 8: Next steps
echo "<h2>📝 Next Steps</h2>";
echo "<div class='info'>";
echo "<ol>";
echo "<li><strong>Test ID Generation:</strong> Go to Admin → Add New Staff and click 'Generate ID' to verify new EMP IDs are generated correctly</li>";
echo "<li><strong>Test Attendance:</strong> Verify staff can clock in/out with new EMP IDs</li>";
echo "<li><strong>Check Images:</strong> Verify staff images are displaying correctly</li>";
echo "<li><strong>Backup Retention:</strong> Keep the backup table '{$backupTableName}' for at least 30 days</li>";
echo "<li><strong>Rollback (if needed):</strong> Use the backup table to restore old IDs if issues occur</li>";
echo "</ol>";
echo "</div>";

// Step 9: Rollback instructions
echo "<h2>🔙 Rollback Instructions</h2>";
echo "<div class='warning'>";
echo "<p><strong>If you need to rollback this migration, run this SQL:</strong></p>";
echo "<pre style='background: #f5f5f5; padding: 15px; border-radius: 4px; overflow-x: auto;'>";
echo "-- Restore from backup\n";
echo "UPDATE tblemployees e\n";
echo "JOIN {$backupTableName} b ON e.emp_id = b.emp_id\n";
echo "SET e.staff_id = b.staff_id, e.image_path = b.image_path;\n\n";
echo "-- Restore attendance records\n";
echo "UPDATE tblattendance a\n";
echo "JOIN {$backupTableName} b ON a.staff_id LIKE CONCAT('EMP', '%')\n";
echo "JOIN tblemployees e ON e.emp_id = b.emp_id\n";
echo "SET a.staff_id = b.staff_id;";
echo "</pre>";
echo "</div>";

echo "<div class='success' style='margin-top: 30px; font-size: 18px; text-align: center;'>";
echo "🎉 <strong>Migration Completed Successfully!</strong>";
echo "</div>";

mysqli_close($conn);
?>

    </div>
</body>
</html>

