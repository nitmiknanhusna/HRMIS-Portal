<?php
/**
 * Update Annual Leave Credits Based on Years of Service
 * This script recalculates and updates annual leave credits for all existing employees
 */

// Include database connection
require_once(__DIR__ . '/../includes/config.php');
require_once(__DIR__ . '/../includes/leave_credit_calculator.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Annual Leave Credits - LMS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #01a9ac;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        h2 {
            color: #404E67;
            margin-top: 30px;
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 2px solid #01a9ac;
            padding-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #28a745;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }
        
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 12px 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #17a2b8;
        }
        
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 12px 15px;
            border-radius: 5px;
            margin: 10px 0;
            border-left: 4px solid #ffc107;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        thead {
            background: #01a9ac;
            color: white;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        tbody tr:hover {
            background: #f5f5f5;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-new {
            background: #ffc107;
            color: #000;
        }
        
        .badge-junior {
            background: #17a2b8;
            color: white;
        }
        
        .badge-mid {
            background: #28a745;
            color: white;
        }
        
        .badge-senior {
            background: #007bff;
            color: white;
        }
        
        .badge-veteran {
            background: #6f42c1;
            color: white;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #01a9ac;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #018a8c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔄 Update Annual Leave Credits</h1>
        <p class="subtitle">Recalculating annual leave based on years of service for all employees</p>
        
        <?php
        // Get Annual Leave type ID
        $annualLeaveQuery = "SELECT id FROM tblleavetype WHERE leave_type LIKE '%Annual%' LIMIT 1";
        $annualLeaveResult = mysqli_query($conn, $annualLeaveQuery);
        
        if (!$annualLeaveResult || mysqli_num_rows($annualLeaveResult) == 0) {
            echo '<div class="error">❌ Error: Annual Leave type not found in database</div>';
            exit;
        }
        
        $annualLeaveRow = mysqli_fetch_assoc($annualLeaveResult);
        $annualLeaveTypeId = $annualLeaveRow['id'];
        
        echo '<div class="info">📋 Annual Leave Type ID: ' . $annualLeaveTypeId . '</div>';

        // Fetch all employees with their date_created
        $employeesQuery = "SELECT emp_id, first_name, last_name, date_created, gender FROM tblemployees ORDER BY date_created ASC";
        $employeesResult = mysqli_query($conn, $employeesQuery);

        if (!$employeesResult) {
            echo '<div class="error">❌ Error fetching employees: ' . mysqli_error($conn) . '</div>';
            exit;
        }

        $totalEmployees = mysqli_num_rows($employeesResult);
        $updatedCount = 0;
        $skippedCount = 0;
        $insertedCount = 0;
        $errorCount = 0;

        echo '<h2>👥 Processing ' . $totalEmployees . ' Employees</h2>';

        echo '<table>';
        echo '<thead><tr><th>#</th><th>Employee</th><th>Service Years</th><th>Tier</th><th>Old Credits</th><th>New Credits</th><th>Status</th></tr></thead>';
        echo '<tbody>';

        $count = 1;
        while ($employee = mysqli_fetch_assoc($employeesResult)) {
            $empId = $employee['emp_id'];
            $fullName = $employee['first_name'] . ' ' . $employee['last_name'];
            $dateCreated = $employee['date_created'];
            $gender = $employee['gender'];

            // Calculate new annual leave credits
            $newCredits = calculateAnnualLeaveCredits($dateCreated);
            $yearsOfService = getYearsOfService($dateCreated);
            $serviceTier = getServiceTier($dateCreated);

            // Determine badge class
            $badgeClass = 'badge-new';
            if ($yearsOfService >= 15) {
                $badgeClass = 'badge-veteran';
            } elseif ($yearsOfService >= 10) {
                $badgeClass = 'badge-senior';
            } elseif ($yearsOfService >= 5) {
                $badgeClass = 'badge-mid';
            } elseif ($yearsOfService >= 2) {
                $badgeClass = 'badge-junior';
            }

            // Check if employee already has annual leave assigned
            $checkQuery = "SELECT available_days FROM employee_leave_types WHERE emp_id = ? AND leave_type_id = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, 'ii', $empId, $annualLeaveTypeId);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);

            $oldCredits = 0;
            $status = '';
            $statusClass = '';

            if (mysqli_num_rows($checkResult) > 0) {
                // Employee has annual leave - update it
                $row = mysqli_fetch_assoc($checkResult);
                $oldCredits = $row['available_days'];

                // Only update if credits have changed
                if ($oldCredits != $newCredits) {
                    $updateQuery = "UPDATE employee_leave_types SET available_days = ? WHERE emp_id = ? AND leave_type_id = ?";
                    $updateStmt = mysqli_prepare($conn, $updateQuery);
                    mysqli_stmt_bind_param($updateStmt, 'iii', $newCredits, $empId, $annualLeaveTypeId);

                    if (mysqli_stmt_execute($updateStmt)) {
                        $status = '✅ Updated';
                        $statusClass = 'success';
                        $updatedCount++;
                    } else {
                        $status = '❌ Error: ' . mysqli_error($conn);
                        $statusClass = 'error';
                        $errorCount++;
                    }
                } else {
                    $status = 'ℹ️ No change';
                    $statusClass = 'info';
                    $skippedCount++;
                }
            } else {
                // Employee doesn't have annual leave - insert it
                $insertQuery = "INSERT INTO employee_leave_types (emp_id, leave_type_id, available_days) VALUES (?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param($insertStmt, 'iii', $empId, $annualLeaveTypeId, $newCredits);

                if (mysqli_stmt_execute($insertStmt)) {
                    $status = '✅ Inserted';
                    $statusClass = 'success';
                    $insertedCount++;
                } else {
                    $status = '❌ Error: ' . mysqli_error($conn);
                    $statusClass = 'error';
                    $errorCount++;
                }

                $oldCredits = '-';
            }

            echo '<tr>';
            echo '<td>' . $count . '</td>';
            echo '<td><strong>' . htmlspecialchars($fullName) . '</strong></td>';
            echo '<td>' . number_format($yearsOfService, 1) . ' years</td>';
            echo '<td><span class="badge ' . $badgeClass . '">' . htmlspecialchars($serviceTier) . '</span></td>';
            echo '<td>' . $oldCredits . ' days</td>';
            echo '<td><strong>' . $newCredits . ' days</strong></td>';
            echo '<td><span class="' . $statusClass . '">' . $status . '</span></td>';
            echo '</tr>';

            $count++;
        }

        echo '</tbody></table>';

        echo '<h2>📊 Summary</h2>';
        echo '<div class="info">';
        echo '<strong>Total Employees Processed:</strong> ' . $totalEmployees . '<br>';
        echo '<strong>Successfully Updated:</strong> ' . $updatedCount . '<br>';
        echo '<strong>Successfully Inserted:</strong> ' . $insertedCount . '<br>';
        echo '<strong>Skipped (No Change):</strong> ' . $skippedCount . '<br>';
        echo '<strong>Errors:</strong> ' . $errorCount;
        echo '</div>';

        // Display annual leave breakdown
        echo '<h2>📋 Annual Leave Tier Structure</h2>';
        $breakdown = getAnnualLeaveBreakdown();

        echo '<table>';
        echo '<thead><tr><th>Service Years</th><th>Annual Leave Days</th><th>Description</th></tr></thead>';
        echo '<tbody>';

        foreach ($breakdown as $tier) {
            echo '<tr>';
            echo '<td><strong>' . $tier['tier'] . '</strong></td>';
            echo '<td>' . $tier['days'] . ' days</td>';
            echo '<td>' . $tier['description'] . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';

        mysqli_close($conn);
        ?>

        <div style="margin-top: 30px; text-align: center;">
            <a href="../admin/staff.php" class="btn">👥 View Staff Management</a>
            <a href="../admin/index.php" class="btn" style="background-color: #404E67;">🏠 Go to Dashboard</a>
        </div>
    </div>
</body>
</html>

