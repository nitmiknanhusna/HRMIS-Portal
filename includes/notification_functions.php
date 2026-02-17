<?php
/**
 * Notification Functions
 * Handles all notification-related database operations
 */

/**
 * Create a new notification
 * 
 * @param int $user_id - Recipient user ID
 * @param int $sender_id - Sender user ID (can be null)
 * @param string $type - Notification type (leave_applied, leave_approved, task_assigned, etc.)
 * @param string $title - Notification title
 * @param string $message - Notification message
 * @param string $link - Link to redirect when clicked (optional)
 * @return bool - True on success, false on failure
 */
function createNotification($user_id, $sender_id, $type, $title, $message, $link = null)
{
    global $conn;

    $query = "INSERT INTO tblnotifications 
              (user_id, sender_id, notification_type, title, message, link, is_read, created_at) 
              VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";

    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        error_log("ERROR: Failed to prepare notification statement: " . mysqli_error($conn));
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'iissss', $user_id, $sender_id, $type, $title, $message, $link);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        error_log("ERROR: Failed to execute notification statement: " . mysqli_stmt_error($stmt));
        return false;
    }

    mysqli_stmt_close($stmt);
    return true;
}

/**
 * Get unread notification count for a user
 * 
 * @param int $user_id - User ID
 * @return int - Number of unread notifications
 */
function getUnreadCount($user_id)
{
    global $conn;

    $query = "SELECT COUNT(*) as count FROM tblnotifications WHERE user_id = ? AND is_read = 0";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return (int)$row['count'];
    }
    
    return 0;
}

/**
 * Get unread notifications for a user
 * 
 * @param int $user_id - User ID
 * @param int $limit - Maximum number of notifications to retrieve (default: 10)
 * @return array - Array of notification objects
 */
function getUnreadNotifications($user_id, $limit = 10)
{
    global $conn;

    $query = "SELECT n.*, 
              CONCAT(e.first_name, ' ', IFNULL(e.middle_name, ''), ' ', e.last_name) AS sender_name,
              e.image_path AS sender_image
              FROM tblnotifications n
              LEFT JOIN tblemployees e ON n.sender_id = e.emp_id
              WHERE n.user_id = ? AND n.is_read = 0
              ORDER BY n.created_at DESC
              LIMIT ?";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'ii', $user_id, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $notifications = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $notifications[] = $row;
    }
    
    return $notifications;
}

/**
 * Mark a notification as read
 * 
 * @param int $notification_id - Notification ID
 * @return bool - True on success, false on failure
 */
function markAsRead($notification_id)
{
    global $conn;

    $query = "UPDATE tblnotifications SET is_read = 1 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $notification_id);
    $result = mysqli_stmt_execute($stmt);
    
    mysqli_stmt_close($stmt);
    return $result;
}

/**
 * Mark all notifications as read for a user
 * 
 * @param int $user_id - User ID
 * @return bool - True on success, false on failure
 */
function markAllAsRead($user_id)
{
    global $conn;

    $query = "UPDATE tblnotifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    $result = mysqli_stmt_execute($stmt);
    
    mysqli_stmt_close($stmt);
    return $result;
}

/**
 * Delete a notification
 * 
 * @param int $notification_id - Notification ID
 * @return bool - True on success, false on failure
 */
function deleteNotification($notification_id)
{
    global $conn;

    $query = "DELETE FROM tblnotifications WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $notification_id);
    $result = mysqli_stmt_execute($stmt);
    
    mysqli_stmt_close($stmt);
    return $result;
}

