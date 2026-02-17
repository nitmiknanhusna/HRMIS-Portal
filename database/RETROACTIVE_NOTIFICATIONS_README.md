# 🔔 Retroactive Notifications Setup Guide

## Overview
This script creates notifications for **existing pending leave applications** that were submitted before the notification system was implemented.

---

## 🎯 What This Script Does

✅ **Finds all pending leave applications** (status = 0) in the database  
✅ **Creates notifications for admins** about these pending leaves  
✅ **Skips duplicates** - won't create notifications that already exist  
✅ **Safe to run multiple times** - intelligent duplicate detection  
✅ **Shows detailed progress** - see exactly what's happening  

---

## 📋 Prerequisites

Before running this script, ensure:

1. ✅ **Notification system is installed**
   - `tblnotifications` table exists in database
   - `includes/notification_functions.php` exists
   - `includes/notification_ajax.php` exists

2. ✅ **Database connection is working**
   - `includes/config.php` is properly configured

3. ✅ **You have admin access**
   - You can access the `database/` folder via browser

---

## 🚀 How to Run

### **Step 1: Open the Script in Browser**

Navigate to:
```
http://localhost/leave_portal/database/create_retroactive_notifications.php
```

### **Step 2: Wait for Processing**

The script will:
- Scan all pending leave applications
- Create notifications for each one
- Display progress in real-time
- Show final statistics

### **Step 3: Review Results**

You'll see:
- ✅ **Total pending leaves found**
- ✅ **Notifications created**
- ✅ **Notifications skipped** (already exist)
- ✅ **Any errors** (if applicable)

### **Step 4: Verify Notifications**

1. Login as **Admin**
2. Check the **notification bell** (top-right corner)
3. You should see notifications for all pending leaves

---

## 📊 Example Output

```
🔔 Create Retroactive Notifications

Starting process... Creating notifications for existing pending leave applications.

Found 5 pending leave applications.

Processing Leave Applications...

✅ Created 2 notification(s) for: Mikeal Hafiz - Annual Leave
✅ Created 2 notification(s) for: Burhan Gafa - Sick Leave
⏭️ Skipped: Nur Itmiknan Husna - Maternity Leave (notification already exists)
✅ Created 2 notification(s) for: Mikeal Hafiz - Compassionate Leave
✅ Created 2 notification(s) for: Burhan Gafa - Study Leave

📊 Final Statistics
Total Pending Leaves Found:        5
Notifications Created:              8
Notifications Skipped:              1
Errors:                             0

✅ Success!
8 notifications have been created successfully!
Admins will now see notifications for all existing pending leave applications.
```

---

## 🔍 What Gets Created

For each pending leave application, the script creates notifications for:

1. **Supervisor** (if the employee has a supervisor assigned)
2. **All Admin users** (excluding supervisor if they're also admin)

**Notification Details**:
- **Title**: "New Leave Application"
- **Message**: "[Employee Name] has applied for [Leave Type] from [Start Date] to [End Date]"
- **Link**: `leave_request.php`
- **Type**: `leave_applied`

---

## ⚠️ Important Notes

### **Safe to Run Multiple Times**
- The script checks for existing notifications before creating new ones
- It won't create duplicate notifications
- You can run it again if new pending leaves are added

### **Only Creates Notifications for Pending Leaves**
- Only leave applications with status = 0 (Pending) get notifications
- Approved (status = 1), Rejected (status = 2), and Recalled (status = 3) leaves are ignored
- This is intentional - only pending leaves need admin attention

### **Performance**
- Script has 5-minute execution time limit
- Can handle hundreds of leave applications
- Shows real-time progress

---

## 🛠️ Troubleshooting

### **Issue: "Database Error" message**
**Solution**:
1. Check that `includes/config.php` has correct database credentials
2. Verify database connection is working
3. Check that `tblnotifications` table exists

### **Issue: "No pending leave applications found"**
**Solution**:
This is normal if:
- All leaves have been approved/rejected
- No leaves exist in the system
- All pending leaves already have notifications

### **Issue: Notifications not appearing in admin dashboard**
**Solution**:
1. Clear browser cache
2. Logout and login again
3. Check that notification polling is working (should refresh every 5 seconds)
4. Verify you're logged in as Admin

### **Issue: "Failed to create notification" errors**
**Solution**:
1. Check database permissions
2. Verify `tblnotifications` table structure is correct
3. Check that `createNotification()` function exists in `includes/notification_functions.php`

---

## 🔄 When to Run This Script

Run this script when:

1. ✅ **First time setting up notification system** - to populate notifications for existing pending leaves
2. ✅ **After database restore** - if you restored an old database backup
3. ✅ **After system migration** - if you moved the system to a new server
4. ✅ **Notifications are missing** - if admins report not seeing pending leave notifications

**You do NOT need to run this script**:
- For new leave applications (notifications are created automatically)
- Every day (only run once or when needed)
- If all notifications are already showing correctly

---

## 📁 Related Files

- **`create_retroactive_notifications.php`** - This script
- **`includes/notification_functions.php`** - Core notification functions
- **`includes/notification_ajax.php`** - AJAX handlers for notifications
- **`admin/leave_functions.php`** - Leave application functions (creates notifications automatically)
- **`REAL_TIME_NOTIFICATIONS_GUIDE.md`** - Complete notification system documentation

---

## 🎉 After Running

Once the script completes successfully:

1. ✅ **All pending leaves will have notifications**
2. ✅ **Admins will see them in the notification dropdown**
3. ✅ **Bell icon will show correct count**
4. ✅ **Clicking notification will redirect to leave request page**

**Future leave applications will automatically create notifications** - you don't need to run this script again unless you restore old data.

---

## 📞 Support

If you encounter any issues:

1. Check the troubleshooting section above
2. Review the error messages displayed by the script
3. Check browser console for JavaScript errors
4. Verify database connection and table structure

---

**Last Updated**: January 2026  
**Version**: 1.0  
**Author**: LMS Development Team

