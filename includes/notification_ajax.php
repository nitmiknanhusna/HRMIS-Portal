<?php
/**
 * Notification AJAX Handler
 * Handles all AJAX requests for notifications
 */

session_start();
include('config.php');
include('notification_functions.php');

// Check if user is logged in
if (!isset($_SESSION['slogin']) || !isset($_SESSION['srole'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['slogin'];
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Handle different actions
switch ($action) {
    case 'get-notifications':
        getNotifications($user_id);
        break;
    
    case 'mark-as-read':
        markNotificationAsRead();
        break;
    
    case 'mark-all-as-read':
        markAllNotificationsAsRead($user_id);
        break;
    
    case 'delete-notification':
        deleteNotificationById();
        break;
    
    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        break;
}

/**
 * Get notifications for the current user
 */
function getNotifications($user_id)
{
    $unread_count = getUnreadCount($user_id);
    $notifications = getUnreadNotifications($user_id, 10);
    
    // Format notifications for display
    $formatted_notifications = array();
    foreach ($notifications as $notif) {
        $formatted_notifications[] = array(
            'id' => $notif['id'],
            'type' => $notif['notification_type'],
            'title' => $notif['title'],
            'message' => $notif['message'],
            'link' => $notif['link'],
            'sender_name' => $notif['sender_name'],
            'sender_image' => $notif['sender_image'],
            'created_at' => $notif['created_at'],
            'time_ago' => getTimeAgo($notif['created_at'])
        );
    }
    
    echo json_encode([
        'status' => 'success',
        'unread_count' => $unread_count,
        'notifications' => $formatted_notifications
    ]);
}

/**
 * Mark a single notification as read
 */
function markNotificationAsRead()
{
    if (!isset($_POST['notification_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Notification ID required']);
        return;
    }
    
    $notification_id = (int)$_POST['notification_id'];
    $result = markAsRead($notification_id);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Notification marked as read']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to mark notification as read']);
    }
}

/**
 * Mark all notifications as read for the current user
 */
function markAllNotificationsAsRead($user_id)
{
    $result = markAllAsRead($user_id);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'All notifications marked as read']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to mark all notifications as read']);
    }
}

/**
 * Delete a notification
 */
function deleteNotificationById()
{
    if (!isset($_POST['notification_id'])) {
        echo json_encode(['status' => 'error', 'message' => 'Notification ID required']);
        return;
    }
    
    $notification_id = (int)$_POST['notification_id'];
    $result = deleteNotification($notification_id);
    
    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Notification deleted']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete notification']);
    }
}

/**
 * Convert timestamp to "time ago" format
 */
function getTimeAgo($timestamp)
{
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return 'Just now';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' min' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $time);
    }
}

