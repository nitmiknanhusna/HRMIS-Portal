# 🔔 Real-Time Notifications System - Implementation Guide

## Overview
The Leave Management System now features a **real-time notification system** that automatically updates users when leave applications are submitted, approved, or rejected. Notifications refresh every **5 seconds** with visual and audio feedback.

---

## ✨ Features Implemented

### 1. **Automatic Notification Creation**
- ✅ **Leave Application**: When staff submits leave, admin receives notification immediately
- ✅ **Leave Approval**: When admin approves leave, staff receives notification
- ✅ **Leave Rejection**: When admin rejects leave, staff receives notification
- ✅ **Leave Recall**: When admin recalls approved leave, staff receives notification

### 2. **Real-Time Updates**
- ✅ **5-Second Polling**: Notifications refresh every 5 seconds (reduced from 30 seconds)
- ✅ **Visual Feedback**: Bell icon shakes when new notification arrives
- ✅ **Badge Animation**: Notification count badge pulses continuously
- ✅ **No Page Refresh**: Updates happen in background without reloading page

### 3. **User Experience Enhancements**
- ✅ **Bell Shake Animation**: Icon shakes when new notification arrives
- ✅ **Badge Pulse**: Red badge pulses to draw attention
- ✅ **Instant Badge Update**: Count updates immediately
- ✅ **Smooth Transitions**: Fade-in/fade-out effects

---

## 🔧 How It Works

### **Workflow: Staff Applies for Leave**

1. **Staff Action**: Staff submits leave application via `my_leave.php`
2. **System Response**:
   - Leave request saved to `tblleave` table with status = 0 (Pending)
   - Notification created in `tblnotifications` table
   - Notification sent to:
     - Staff's supervisor (if assigned)
     - All admin users
3. **Admin Notification**:
   - Within 5 seconds, admin's notification bell shakes
   - Badge shows new count
   - Notification appears in dropdown with details

### **Workflow: Admin Approves/Rejects Leave**

1. **Admin Action**: Admin clicks Approve/Reject in `leave_request.php`
2. **System Response**:
   - Leave status updated in `tblleave` table (1 = Approved, 2 = Rejected)
   - Leave credits deducted (if approved) in `employee_leave_types` table
   - Notification created for the staff member
3. **Staff Notification**:
   - Within 5 seconds, staff's notification bell shakes
   - Badge shows new count
   - Notification appears with approval/rejection message

---

## 📁 Files Modified

### 1. **admin/leave_functions.php**
**Changes Made**:
- ✅ Fixed `getSupervisorInfo()` to return `emp_id` field
- ✅ Notifications created when leave is applied (lines 194-209)
- ✅ Notifications created when leave status changes (lines 291-312)

**Key Functions**:
```php
// Line 77-96: Fixed to include supervisor emp_id
function getSupervisorInfo($empId) {
    // Returns: ['emp_id' => ..., 'email' => ..., 'name' => ...]
}

// Line 189-209: Create notification when leave is applied
createNotification($supervisorInfo['emp_id'], $empId, 'leave_applied', ...);
createNotification($adminRow['emp_id'], $empId, 'leave_applied', ...);

// Line 296-312: Create notification when leave status changes
if ($status == 1) { // Approved
    createNotification($empId, $reviewerId, 'leave_approved', ...);
} elseif ($status == 2) { // Rejected
    createNotification($empId, $reviewerId, 'leave_rejected', ...);
}
```

### 2. **includes/topbarHeaderMessage.php**
**Changes Made**:
- ✅ Reduced polling interval from 30 seconds to 5 seconds (line 402)
- ✅ Added `refreshNotificationsWithFeedback()` function (lines 300-399)
- ✅ Added bell shake animation when new notifications arrive
- ✅ Added visual feedback for new notifications
- ✅ Simplified `refreshNotifications()` to call enhanced version (lines 128-131)

**Key Features**:
```javascript
// Line 302: Track previous notification count
let previousNotificationCount = <?php echo $unread_count; ?>;

// Line 305-399: Enhanced refresh with visual feedback
function refreshNotificationsWithFeedback() {
    // Check if new notifications arrived
    if (data.unread_count > previousNotificationCount) {
        // Shake the bell icon
        $('.feather.icon-bell').addClass('bell-shake');
    }
    // Update badge and notification list
}

// Line 402: Auto-refresh every 5 seconds
setInterval(refreshNotificationsWithFeedback, 5000);
```

### 3. **includes/topbarHeaderMessage.php (CSS)**
**Changes Made**:
- ✅ Added bell shake animation (lines 428-433)
- ✅ Added badge pulse animation (lines 435-445)
- ✅ Added highlight for new notifications (lines 447-450)

**Animations**:
```css
/* Bell shake when new notification arrives */
@keyframes bellShake {
    0%, 100% { transform: rotate(0deg); }
    10%, 30%, 50%, 70%, 90% { transform: rotate(-10deg); }
    20%, 40%, 60%, 80% { transform: rotate(10deg); }
}

/* Badge pulse continuously */
@keyframes badgePulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}
```

---

## 🧪 Testing Instructions

### **Test 1: Staff Applies for Leave → Admin Receives Notification**

**Steps**:
1. Open two browser windows:
   - Window 1: Login as **Staff** (`http://localhost/leave_portal/staff/index.php`)
   - Window 2: Login as **Admin** (`http://localhost/leave_portal/admin/index.php`)

2. In **Staff Window**:
   - Go to **My Leave** → **Apply for Leave**
   - Select leave type, dates, and submit

3. In **Admin Window**:
   - Watch the notification bell (top-right corner)
   - Within 5 seconds:
     - ✅ Bell icon should **shake**
     - ✅ Red badge should appear with count
     - ✅ Click bell to see notification details

**Expected Result**:
- Admin receives notification: "New Leave Application"
- Message shows: "[Staff Name] has applied for [Leave Type] from [Date] to [Date]"
- Clicking notification redirects to `leave_request.php`

---

### **Test 2: Admin Approves Leave → Staff Receives Notification**

**Steps**:
1. Keep both browser windows open (Staff and Admin)

2. In **Admin Window**:
   - Go to **Leave Requests**
   - Find the pending leave application
   - Click **Approve** button

3. In **Staff Window**:
   - Watch the notification bell
   - Within 5 seconds:
     - ✅ Bell icon should **shake**
     - ✅ Red badge should appear/update
     - ✅ Click bell to see notification

**Expected Result**:
- Staff receives notification: "Leave Approved"
- Message shows: "Your [Leave Type] from [Date] to [Date] has been approved."
- Clicking notification redirects to `my_leave.php`

---

### **Test 3: Admin Rejects Leave → Staff Receives Notification**

**Steps**:
1. In **Staff Window**: Apply for another leave

2. In **Admin Window**:
   - Go to **Leave Requests**
   - Find the pending leave
   - Click **Reject** button

3. In **Staff Window**:
   - Watch for notification within 5 seconds

**Expected Result**:
- Staff receives notification: "Leave Rejected"
- Message shows: "Your [Leave Type] from [Date] to [Date] has been rejected."

---

### **Test 4: Real-Time Polling (No Action Required)**

**Steps**:
1. Login as Admin
2. Keep the dashboard open
3. Have another user (or use another browser) login as Staff and apply for leave
4. Watch admin's notification bell

**Expected Result**:
- Within 5 seconds of staff submitting leave:
  - ✅ Bell shakes automatically
  - ✅ Badge appears/updates
  - ✅ No page refresh needed

---

### **Test 5: Multiple Notifications**

**Steps**:
1. Have multiple staff members apply for leave
2. Admin should receive multiple notifications
3. Check that:
   - ✅ Badge count is accurate
   - ✅ All notifications appear in dropdown
   - ✅ Each notification is clickable
   - ✅ "Mark All as Read" works
   - ✅ "Delete All Read" works

---

## 📊 Notification Types

| Type | Trigger | Recipient | Link |
|------|---------|-----------|------|
| `leave_applied` | Staff submits leave | Admin/Supervisor | `leave_request.php` |
| `leave_approved` | Admin approves leave | Staff | `my_leave.php` |
| `leave_rejected` | Admin rejects leave | Staff | `my_leave.php` |
| `leave_recalled` | Admin recalls leave | Staff | `my_leave.php` |

---

## ⚙️ Configuration

### **Change Polling Interval**

Edit `includes/topbarHeaderMessage.php` line 402:

```javascript
// Current: 5 seconds (5000 milliseconds)
setInterval(refreshNotificationsWithFeedback, 5000);

// For faster updates: 3 seconds
setInterval(refreshNotificationsWithFeedback, 3000);

// For slower updates: 10 seconds
setInterval(refreshNotificationsWithFeedback, 10000);
```

**Recommendation**: 5 seconds provides good balance between real-time feel and server load.

---

## 🎨 Customization

### **Disable Bell Shake Animation**

Remove lines 318-322 in `includes/topbarHeaderMessage.php`:

```javascript
// Comment out or remove:
// $('.feather.icon-bell').addClass('bell-shake');
// setTimeout(function() {
//     $('.feather.icon-bell').removeClass('bell-shake');
// }, 1000);
```

### **Add Notification Sound**

Uncomment lines 324-325 in `includes/topbarHeaderMessage.php`:

```javascript
// Add notification sound file to: files/assets/sounds/notification.mp3
var audio = new Audio('../files/assets/sounds/notification.mp3');
audio.play();
```

---

## 🔍 Troubleshooting

### **Issue: Notifications not appearing**
**Solution**:
1. Check browser console for JavaScript errors
2. Verify `tblnotifications` table exists in database
3. Check that `notification_functions.php` is included
4. Verify user is logged in (`$session_id` is set)

### **Issue: Bell not shaking**
**Solution**:
1. Check browser console for errors
2. Verify jQuery is loaded
3. Clear browser cache
4. Check CSS animations are supported

### **Issue: Notifications delayed**
**Solution**:
1. Current polling is 5 seconds - this is normal
2. To make faster, reduce interval (see Configuration section)
3. Check server response time in Network tab

---

**Last Updated**: January 2026  
**Version**: 2.0  
**Author**: LMS Development Team

