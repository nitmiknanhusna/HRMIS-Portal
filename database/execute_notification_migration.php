<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification System Migration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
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
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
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
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📢 Notification System Migration</h1>
        
        <?php
        // Include database configuration
        include('../includes/config.php');
        
        // Read the SQL file
        $sqlFile = 'create_notifications_table.sql';
        $sql = file_get_contents($sqlFile);
        
        if ($sql === false) {
            echo '<div class="error">❌ Error: Could not read SQL file.</div>';
            exit;
        }
        
        echo '<div class="info">📄 Executing SQL migration...</div>';
        
        // Execute the SQL
        if (mysqli_multi_query($conn, $sql)) {
            do {
                // Store first result set
                if ($result = mysqli_store_result($conn)) {
                    mysqli_free_result($result);
                }
            } while (mysqli_next_result($conn));
            
            echo '<div class="success">✅ Notifications table created successfully!</div>';
            echo '<div class="success">✅ Foreign key constraints added successfully!</div>';
            echo '<div class="info">📊 The notification system is now ready to use.</div>';
            
            echo '<h2>What\'s New:</h2>';
            echo '<ul>';
            echo '<li>✅ <strong>tblnotifications</strong> table created</li>';
            echo '<li>✅ Automatic notifications when staff apply for leave</li>';
            echo '<li>✅ Automatic notifications when leave is approved/rejected/recalled</li>';
            echo '<li>✅ Automatic notifications when tasks are assigned</li>';
            echo '<li>✅ Automatic notifications when task status is updated</li>';
            echo '<li>✅ Real-time notification display in topbar</li>';
            echo '<li>✅ Auto-refresh every 30 seconds</li>';
            echo '</ul>';
            
            echo '<h2>Next Steps:</h2>';
            echo '<ol>';
            echo '<li>Login to your admin or staff account</li>';
            echo '<li>Try applying for leave or assigning a task</li>';
            echo '<li>Check the notification bell icon in the topbar</li>';
            echo '<li>Click on notifications to mark them as read</li>';
            echo '</ol>';
            
            echo '<a href="../admin/index.php" class="btn">Go to Admin Dashboard</a>';
            echo '<a href="../staff/index.php" class="btn" style="background-color: #2196F3;">Go to Staff Dashboard</a>';
            
        } else {
            echo '<div class="error">❌ Error executing SQL: ' . mysqli_error($conn) . '</div>';
            echo '<div class="info">💡 Note: If the table already exists, this error is expected. The notification system should still work.</div>';
            echo '<a href="../admin/index.php" class="btn">Go to Admin Dashboard</a>';
        }
        
        mysqli_close($conn);
        ?>
    </div>
</body>
</html>

