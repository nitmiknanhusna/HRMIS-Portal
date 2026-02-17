<?php
// Include notification functions
include_once(__DIR__ . '/notification_functions.php');

// Get unread notification count
$unread_count = getUnreadCount($session_id);
$notifications = getUnreadNotifications($session_id, 10);
?>

<ul class="nav-right">
    <!-- Notification Bell -->
    <li class="header-notification" id="notification-bell-container">
        <div class="dropdown-primary dropdown">
            <div class="dropdown-toggle" data-toggle="dropdown" id="notification-bell">
                <i class="feather icon-bell"></i>
                <?php if ($unread_count > 0): ?>
                    <span class="badge badge-danger" id="notification-badge"><?= $unread_count ?></span>
                <?php else: ?>
                    <span class="badge badge-danger" id="notification-badge" style="display: none;">0</span>
                <?php endif; ?>
            </div>
            <ul class="show-notification notification-dropdown dropdown-menu"
                data-dropdown-in="fadeIn"
                data-dropdown-out="fadeOut"
                id="notification-dropdown">
                <li>
                    <h6 class="notification-header">
                        Notifications
                        <?php if ($unread_count > 0): ?>
                            <a href="javascript:void(0)" id="mark-all-read" class="label label-danger float-right">Mark all as read</a>
                        <?php endif; ?>
                    </h6>
                </li>
                <li>
                    <div class="notification-list" id="notification-list">
                        <?php if (count($notifications) > 0): ?>
                            <?php foreach ($notifications as $notif): ?>
                                <div class="notification-item" data-id="<?= $notif['id'] ?>" data-link="<?= $notif['link'] ?>">
                                    <div class="media">
                                        <img class="d-flex align-self-center img-radius"
                                             src="<?= !empty($notif['sender_image']) ? $notif['sender_image'] : '../files/assets/images/avatar-4.jpg' ?>"
                                             alt="<?= htmlspecialchars($notif['sender_name']) ?>">
                                        <div class="media-body">
                                            <h5 class="notification-user"><?= htmlspecialchars($notif['sender_name']) ?></h5>
                                            <p class="notification-msg"><?= htmlspecialchars($notif['message']) ?></p>
                                            <span class="notification-time"><?= getTimeAgo($notif['created_at']) ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="notification-empty">
                                <i class="feather icon-bell"></i>
                                <p>No new notifications</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>
            </ul>
        </div>
    </li>

    <!-- User Profile -->
    <li class="user-profile header-notification">
        <div class="dropdown-primary dropdown">
            <div class="dropdown-toggle" data-toggle="dropdown">
                <?php
                    $image_src = !empty($session_image) ? $session_image : '..\files\assets\images\avatar-4.jpg';
                    echo '<img src="' . $image_src . '" class="img-radius" alt="User-Profile-Image">';

                    // Display "Admin" for Admin role, "Staff" for other roles
                    $display_name = ($session_role == 'Admin') ? 'Admin' : 'Staff';
                ?>
                <span><?php echo $display_name; ?></span>
                <i class="feather icon-chevron-down"></i>
            </div>
            <ul class="show-notification profile-notification dropdown-menu"
                data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
                <li>
                    <a href="staff_detailed.php?id=<?= $session_id ?>&view=2">
                        <i class="feather icon-user"></i> Profile
                    </a>
                </li>
                <!-- <li>
                    <a href="../lock_screen.php">
                        <i class="feather icon-lock"></i> Lock Screen
                    </a>
                </li> -->
                <li>
                    <a href="../logout.php">
                        <i class="feather icon-log-out"></i> Logout
                    </a>
                </li>
            </ul>

        </div>
    </li>
</ul>

<?php
/**
 * Helper function to convert timestamp to "time ago" format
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
?>


<!-- Notification Styles -->
<style>
/* Notification Bell - Professional Styling */
#notification-bell-container {
    position: relative;
    cursor: pointer;
    margin-right: 15px;
}

#notification-bell {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: transparent;
    transition: background-color 0.3s ease;
}

#notification-bell:hover {
    background-color: rgba(255, 255, 255, 0.1);
}

#notification-bell i {
    font-size: 20px;
    color: #fff;
}

#notification-badge {
    position: absolute;
    top: 2px;
    right: 2px;
    min-width: 18px;
    height: 18px;
    border-radius: 50%;
    font-size: 10px;
    font-weight: 600;
    line-height: 18px;
    text-align: center;
    padding: 0 5px;
    background-color: #ff5370;
    color: #fff;
    border: 2px solid #4680ff;
    animation: badgePulse 2s infinite;
}

/* Bell shake animation */
@keyframes bellShake {
    0%, 100% { transform: rotate(0deg); }
    10%, 30%, 50%, 70%, 90% { transform: rotate(-10deg); }
    20%, 40%, 60%, 80% { transform: rotate(10deg); }
}

.bell-shake {
    animation: bellShake 0.5s ease-in-out;
}

/* Badge pulse animation */
@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Notification Dropdown */
.notification-dropdown {
    width: 350px;
    max-height: 500px;
    overflow-y: auto;
    padding: 0 !important;
    margin-top: 10px !important;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    border: none;
}

.notification-header {
    padding: 15px 20px;
    margin: 0;
    border-bottom: 1px solid #f1f1f1;
    font-size: 14px;
    font-weight: 600;
    color: #333;
}

.notification-list {
    max-height: 400px;
    overflow-y: auto;
}

.notification-item {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f1f1;
    cursor: pointer;
    transition: background-color 0.2s;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

.notification-item .media {
    display: flex;
    align-items: flex-start;
}

.notification-item img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 15px;
}

.notification-item .media-body {
    flex: 1;
}

.notification-user {
    font-size: 13px;
    font-weight: 600;
    margin: 0 0 5px 0;
    color: #333;
}

.notification-msg {
    font-size: 12px;
    margin: 0 0 5px 0;
    color: #666;
    line-height: 1.4;
}

.notification-time {
    font-size: 11px;
    color: #999;
}

.notification-empty {
    text-align: center;
    padding: 40px 20px;
    color: #999;
}

.notification-empty i {
    font-size: 48px;
    margin-bottom: 10px;
    opacity: 0.3;
}

.notification-empty p {
    margin: 0;
    font-size: 14px;
}

#mark-all-read {
    font-size: 11px;
    padding: 2px 8px;
    cursor: pointer;
}

/* Scrollbar styling */
.notification-list::-webkit-scrollbar {
    width: 6px;
}

.notification-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.notification-list::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 3px;
}

.notification-list::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    #notification-bell-container {
        margin-right: 10px;
    }

    #notification-bell {
        width: 36px;
        height: 36px;
    }

    #notification-bell i {
        font-size: 18px;
    }

    .notification-dropdown {
        width: 300px;
        right: -50px;
    }
}
</style>

<!-- Notification JavaScript -->
<script>
// Global variable to track if dropdown is open
var isNotificationDropdownOpen = false;
var lastNotificationCount = <?= $unread_count ?>;


$(document).ready(function() {
    console.log('Notification system initialized');

    // Handle notification item click
    $(document).on('click', '.notification-item', function() {
        var notificationId = $(this).data('id');
        var link = $(this).data('link');

        // Mark as read
        $.ajax({
            url: '../includes/notification_ajax.php',
            type: 'POST',
            data: {
                action: 'mark-as-read',
                notification_id: notificationId
            },
            success: function(response) {
                console.log('Notification marked as read:', response);
            }
        });

        // Redirect to link if exists
        if (link && link !== 'null' && link !== '') {
            window.location.href = link;
        }
    });

    // Handle mark all as read
    $(document).on('click', '#mark-all-read', function(e) {
        e.preventDefault();
        e.stopPropagation();

        $.ajax({
            url: '../includes/notification_ajax.php',
            type: 'POST',
            data: { action: 'mark-all-as-read' },
            success: function(response) {
                console.log('All notifications marked as read:', response);
                refreshNotifications();
            }
        });
    });

    // Track dropdown state
    $('#notification-bell').on('click', function() {
        isNotificationDropdownOpen = !isNotificationDropdownOpen;
        console.log('Notification dropdown:', isNotificationDropdownOpen ? 'opened' : 'closed');
    });

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#notification-bell-container').length) {
            if (isNotificationDropdownOpen) {
                isNotificationDropdownOpen = false;
                console.log('Notification dropdown closed (clicked outside)');
            }
        }
    });
});

/**
 * Refresh notifications from server
 */
function refreshNotifications() {
    console.log('Refreshing notifications...');

    $.ajax({
        url: '../includes/notification_ajax.php',
        type: 'POST',
        data: { action: 'get-notifications' },
        dataType: 'json',
        success: function(data) {
            console.log('Notification refresh response:', data);

            if (data.status === 'success') {
                // Update badge count (ALWAYS)
                if (data.unread_count > 0) {
                    $('#notification-badge').text(data.unread_count).show();
                } else {
                    $('#notification-badge').hide();
                }

                // Check if new notifications arrived
                if (data.unread_count > lastNotificationCount) {
                    // Shake the bell
                    $('#notification-bell').addClass('bell-shake');
                    setTimeout(function() {
                        $('#notification-bell').removeClass('bell-shake');
                    }, 500);

                    console.log('New notifications detected! Count:', data.unread_count);
                }

                lastNotificationCount = data.unread_count;

                // Update notification list ONLY if dropdown is closed
                if (!isNotificationDropdownOpen) {
                    updateNotificationList(data.notifications, data.unread_count);
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Notification refresh error:', error);
        }
    });
}

/**
 * Update the notification list HTML
 */
function updateNotificationList(notifications, unreadCount) {
    var headerHtml = '<h6 class="notification-header">Notifications';
    if (unreadCount > 0) {
        headerHtml += '<a href="javascript:void(0)" id="mark-all-read" class="label label-danger float-right">Mark all as read</a>';
    }
    headerHtml += '</h6>';

    var listHtml = '';
    if (notifications.length > 0) {
        notifications.forEach(function(notif) {
            var senderImage = notif.sender_image && notif.sender_image !== 'null' && notif.sender_image !== ''
                ? notif.sender_image
                : '../files/assets/images/avatar-4.jpg';

            listHtml += '<div class="notification-item" data-id="' + notif.id + '" data-link="' + (notif.link || '') + '">';
            listHtml += '  <div class="media">';
            listHtml += '    <img class="d-flex align-self-center img-radius" src="' + senderImage + '" alt="' + escapeHtml(notif.sender_name) + '">';
            listHtml += '    <div class="media-body">';
            listHtml += '      <h5 class="notification-user">' + escapeHtml(notif.sender_name) + '</h5>';
            listHtml += '      <p class="notification-msg">' + escapeHtml(notif.message) + '</p>';
            listHtml += '      <span class="notification-time">' + notif.time_ago + '</span>';
            listHtml += '    </div>';
            listHtml += '  </div>';
            listHtml += '</div>';
        });
    } else {
        listHtml = '<div class="notification-empty">';
        listHtml += '  <i class="feather icon-bell"></i>';
        listHtml += '  <p>No new notifications</p>';
        listHtml += '</div>';
    }

    $('#notification-dropdown').html(
        '<li>' + headerHtml + '</li>' +
        '<li><div class="notification-list" id="notification-list">' + listHtml + '</div></li>'
    );
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    if (!text) return '';
    var map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

// Auto-refresh notifications every 5 seconds
window.addEventListener('load', function() {
    setInterval(refreshNotifications, 5000);
    console.log('Notification auto-refresh started - polling every 5 seconds');
});

</script>
