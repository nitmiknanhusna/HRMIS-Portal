<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Leave Types - LMS</title>
    <style>
        body {
            font-family: 'Segoe UI', 'Open Sans', Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #404E67;
            border-bottom: 3px solid #01a9ac;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        h2 {
            color: #01a9ac;
            margin-top: 30px;
            font-size: 20px;
        }
        .success {
            color: #4CAF50;
            padding: 10px;
            background-color: #e8f5e9;
            border-left: 4px solid #4CAF50;
            margin: 10px 0;
        }
        .error {
            color: #f44336;
            padding: 10px;
            background-color: #ffebee;
            border-left: 4px solid #f44336;
            margin: 10px 0;
        }
        .info {
            color: #2196F3;
            padding: 10px;
            background-color: #e3f2fd;
            border-left: 4px solid #2196F3;
            margin: 10px 0;
        }
        .leave-type-card {
            background: #f8f9fa;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
            border-left: 4px solid #01a9ac;
        }
        .leave-type-card h3 {
            margin: 0 0 5px 0;
            color: #404E67;
            font-size: 16px;
        }
        .leave-type-card p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        .days {
            font-weight: bold;
            color: #01a9ac;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #01a9ac;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #018a8d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #01a9ac;
            color: white;
        }
        table tr:hover {
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Update Leave Types with Sensible Credits</h1>
        
        <?php
        // Include database configuration
        include('../includes/config.php');
        
        echo '<div class="info">🔄 Starting leave types update...</div>';
        
        // Define comprehensive leave types with Malaysian standards
        $leaveTypes = [
            [
                'leave_type' => 'Annual Leave',
                'description' => 'Paid vacation leave for rest and recreation. Accrued annually based on years of service.',
                'assign_days' => 14,
                'status' => 1
            ],
            [
                'leave_type' => 'Sick Leave',
                'description' => 'Leave for medical illness or injury. Medical certificate required for absences exceeding 2 consecutive days.',
                'assign_days' => 14,
                'status' => 1
            ],
            [
                'leave_type' => 'Hospitalization Leave',
                'description' => 'Extended medical leave for hospitalization. Requires hospital admission documentation.',
                'assign_days' => 60,
                'status' => 1
            ],
            [
                'leave_type' => 'Maternity Leave',
                'description' => 'Leave for female employees for childbirth and postnatal care. As per Employment Act 1955.',
                'assign_days' => 98,
                'status' => 1
            ],
            [
                'leave_type' => 'Paternity Leave',
                'description' => 'Leave for male employees upon birth of child. Supports family bonding and care.',
                'assign_days' => 7,
                'status' => 1
            ],
            [
                'leave_type' => 'Compassionate Leave',
                'description' => 'Leave for bereavement or family emergencies. Granted for death of immediate family members.',
                'assign_days' => 5,
                'status' => 1
            ],
            [
                'leave_type' => 'Marriage Leave',
                'description' => 'Special leave granted for employee\'s own marriage ceremony and related activities.',
                'assign_days' => 3,
                'status' => 1
            ],
            [
                'leave_type' => 'Study Leave',
                'description' => 'Leave for attending examinations or educational programs related to professional development.',
                'assign_days' => 5,
                'status' => 1
            ],
            [
                'leave_type' => 'Unpaid Leave',
                'description' => 'Leave without pay for personal reasons not covered by other leave types. Subject to approval.',
                'assign_days' => 30,
                'status' => 1
            ],
            [
                'leave_type' => 'Emergency Leave',
                'description' => 'Urgent leave for unforeseen emergencies. Requires immediate supervisor approval.',
                'assign_days' => 3,
                'status' => 1
            ],
            [
                'leave_type' => 'Hajj Leave',
                'description' => 'Special leave for Muslim employees to perform Hajj pilgrimage. Once in a lifetime benefit.',
                'assign_days' => 10,
                'status' => 1
            ],
            [
                'leave_type' => 'Replacement Leave',
                'description' => 'Compensatory leave for working on public holidays or rest days. Granted on case-by-case basis.',
                'assign_days' => 12,
                'status' => 1
            ]
        ];

        // First, update existing Annual Leave
        echo '<h2>📝 Updating Existing Leave Types</h2>';

        $updateQuery = "UPDATE tblleavetype SET
                        description = 'Paid vacation leave for rest and recreation. Accrued annually based on years of service.',
                        assign_days = 14
                        WHERE leave_type = 'Annual Leave'";

        if (mysqli_query($conn, $updateQuery)) {
            echo '<div class="success">✅ Updated Annual Leave: 14 days</div>';
        } else {
            echo '<div class="error">❌ Error updating Annual Leave: ' . mysqli_error($conn) . '</div>';
        }

        // Insert new leave types
        echo '<h2>➕ Adding New Leave Types</h2>';

        $currentDateTime = date('Y-m-d H:i:s');
        $insertedCount = 0;
        $skippedCount = 0;

        foreach ($leaveTypes as $leave) {
            // Skip Annual Leave as we already updated it
            if ($leave['leave_type'] === 'Annual Leave') {
                continue;
            }

            // Check if leave type already exists
            $checkQuery = "SELECT id FROM tblleavetype WHERE leave_type = ?";
            $checkStmt = mysqli_prepare($conn, $checkQuery);
            mysqli_stmt_bind_param($checkStmt, 's', $leave['leave_type']);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);

            if (mysqli_num_rows($checkResult) > 0) {
                echo '<div class="info">ℹ️ ' . $leave['leave_type'] . ' already exists - skipped</div>';
                $skippedCount++;
            } else {
                // Insert new leave type
                $insertQuery = "INSERT INTO tblleavetype (leave_type, description, creation_date, assign_days, status)
                               VALUES (?, ?, ?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param($insertStmt, 'sssii',
                    $leave['leave_type'],
                    $leave['description'],
                    $currentDateTime,
                    $leave['assign_days'],
                    $leave['status']
                );

                if (mysqli_stmt_execute($insertStmt)) {
                    echo '<div class="success">✅ Added ' . $leave['leave_type'] . ': ' . $leave['assign_days'] . ' days</div>';
                    $insertedCount++;
                } else {
                    echo '<div class="error">❌ Error adding ' . $leave['leave_type'] . ': ' . mysqli_error($conn) . '</div>';
                }
            }
        }

        echo '<h2>📊 Summary</h2>';
        echo '<div class="info">';
        echo '<strong>Total Leave Types Processed:</strong> ' . count($leaveTypes) . '<br>';
        echo '<strong>Successfully Added:</strong> ' . $insertedCount . '<br>';
        echo '<strong>Skipped (Already Exists):</strong> ' . $skippedCount . '<br>';
        echo '<strong>Updated:</strong> 1 (Annual Leave)';
        echo '</div>';

        // Display all leave types
        echo '<h2>📋 Complete Leave Types List</h2>';

        $allLeavesQuery = "SELECT * FROM tblleavetype ORDER BY leave_type ASC";
        $allLeavesResult = mysqli_query($conn, $allLeavesQuery);

        if (mysqli_num_rows($allLeavesResult) > 0) {
            echo '<table>';
            echo '<thead><tr><th>#</th><th>Leave Type</th><th>Days</th><th>Description</th><th>Status</th></tr></thead>';
            echo '<tbody>';

            $count = 1;
            while ($row = mysqli_fetch_assoc($allLeavesResult)) {
                $statusText = $row['status'] == 1 ? '<span style="color: green;">Active</span>' : '<span style="color: red;">Inactive</span>';
                echo '<tr>';
                echo '<td>' . $count . '</td>';
                echo '<td><strong>' . htmlspecialchars($row['leave_type']) . '</strong></td>';
                echo '<td><span class="days">' . $row['assign_days'] . ' days</span></td>';
                echo '<td>' . htmlspecialchars($row['description']) . '</td>';
                echo '<td>' . $statusText . '</td>';
                echo '</tr>';
                $count++;
            }

            echo '</tbody></table>';
        }

        mysqli_close($conn);
        ?>

        <h2>✨ Leave Types Breakdown</h2>

        <div class="leave-type-card">
            <h3>🏖️ Annual Leave - 14 days</h3>
            <p>Standard vacation leave. Increases with years of service (typically 14-20 days).</p>
        </div>

        <div class="leave-type-card">
            <h3>🤒 Sick Leave - 14 days</h3>
            <p>For illness/injury. MC required for 2+ consecutive days.</p>
        </div>

        <div class="leave-type-card">
            <h3>🏥 Hospitalization Leave - 60 days</h3>
            <p>Extended medical leave requiring hospital admission.</p>
        </div>

        <div class="leave-type-card">
            <h3>👶 Maternity Leave - 98 days</h3>
            <p>For childbirth (14 weeks as per Malaysian Employment Act).</p>
        </div>

        <div class="leave-type-card">
            <h3>👨‍👧 Paternity Leave - 7 days</h3>
            <p>For fathers upon birth of child.</p>
        </div>

        <div class="leave-type-card">
            <h3>💐 Compassionate Leave - 5 days</h3>
            <p>For bereavement or family emergencies.</p>
        </div>

        <div class="leave-type-card">
            <h3>💒 Marriage Leave - 3 days</h3>
            <p>For employee's own marriage.</p>
        </div>

        <div class="leave-type-card">
            <h3>📚 Study Leave - 5 days</h3>
            <p>For examinations and professional development.</p>
        </div>

        <div class="leave-type-card">
            <h3>💼 Unpaid Leave - 30 days</h3>
            <p>Leave without pay for personal reasons.</p>
        </div>

        <div class="leave-type-card">
            <h3>🚨 Emergency Leave - 3 days</h3>
            <p>For urgent unforeseen emergencies.</p>
        </div>

        <div class="leave-type-card">
            <h3>🕌 Hajj Leave - 10 days</h3>
            <p>For Muslim employees performing Hajj pilgrimage.</p>
        </div>

        <div class="leave-type-card">
            <h3>🔄 Replacement Leave - 12 days</h3>
            <p>Compensatory leave for working on public holidays.</p>
        </div>

        <div style="margin-top: 30px; text-align: center;">
            <a href="../admin/leave_type.php" class="btn">📋 View Leave Types in Admin Panel</a>
            <a href="../admin/index.php" class="btn" style="background-color: #404E67;">🏠 Go to Dashboard</a>
        </div>
    </div>
</body>
</html>

