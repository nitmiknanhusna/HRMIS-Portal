<?php
// Script to execute the staff name updates
require_once(__DIR__ . '/../includes/config.php');

echo "<h2>Updating Staff Names and Pictures...</h2>";

// First, update ALL employee pictures to user.jpg
$sql1 = "UPDATE tblemployees SET image_path = '../uploads/images/user.jpg'";
if (mysqli_query($conn, $sql1)) {
    echo "<p style='color: green;'>✓ All employee pictures updated to user.jpg</p>";
} else {
    echo "<p style='color: red;'>✗ Error updating pictures: " . mysqli_error($conn) . "</p>";
}

// Update emp_id 1: Change to Naim Danial
$sql2 = "UPDATE tblemployees 
         SET first_name = 'Naim', 
             last_name = 'Danial', 
             middle_name = '',
             image_path = '../uploads/images/user.jpg'
         WHERE emp_id = 1";
if (mysqli_query($conn, $sql2)) {
    echo "<p style='color: green;'>✓ Admin updated to Naim Danial</p>";
} else {
    echo "<p style='color: red;'>✗ Error updating admin: " . mysqli_error($conn) . "</p>";
}

// Update emp_id 2: Change to Mikeal Hafiz
$sql3 = "UPDATE tblemployees 
         SET first_name = 'Mikeal', 
             last_name = 'Hafiz', 
             middle_name = '',
             email_id = 'mike@gmail.com',
             image_path = '../uploads/images/user.jpg'
         WHERE emp_id = 2";
if (mysqli_query($conn, $sql3)) {
    echo "<p style='color: green;'>✓ Staff (emp_id 2) updated to Mikeal Hafiz</p>";
} else {
    echo "<p style='color: red;'>✗ Error updating staff 2: " . mysqli_error($conn) . "</p>";
}

// Update emp_id 3: Change to Burhan Gafa
$sql4 = "UPDATE tblemployees 
         SET first_name = 'Burhan', 
             last_name = 'Gafa', 
             middle_name = '',
             email_id = 'bridget@gmail.com',
             image_path = '../uploads/images/user.jpg'
         WHERE emp_id = 3";
if (mysqli_query($conn, $sql4)) {
    echo "<p style='color: green;'>✓ Staff (emp_id 3) updated to Burhan Gafa</p>";
} else {
    echo "<p style='color: red;'>✗ Error updating staff 3: " . mysqli_error($conn) . "</p>";
}

// Check if Nur Itmiknan Husna already exists
$check = "SELECT * FROM tblemployees WHERE email_id = 'itmiknanhusna@gmail.com'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) == 0) {
    // Add Nur Itmiknan Husna as a new staff member
    $sql5 = "INSERT INTO tblemployees (department, first_name, last_name, middle_name, phone_number, designation, email_id, password, gender, image_path, role, staff_id, is_supervisor, password_reset, lock_unlock, date_created, supervisor_id, can_be_assigned) 
             VALUES (1, 'Nur Itmiknan', 'Husna', '', '0000000003', 'Mobile App Developer', 'itmiknanhusna@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Female', '../uploads/images/user.jpg', 'Staff', 'LLM 004', 0, 1, 0, NOW(), 3, 'YES')";
    if (mysqli_query($conn, $sql5)) {
        echo "<p style='color: green;'>✓ New staff Nur Itmiknan Husna added successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding new staff: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠ Nur Itmiknan Husna already exists, skipping insert</p>";
}

echo "<h3>Update Complete!</h3>";
echo "<p><a href='../admin/staff.php'>Go to Staff Management</a></p>";

mysqli_close($conn);
?>

