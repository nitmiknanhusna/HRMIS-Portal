# 🎯 Tiered Annual Leave System - Implementation Guide

## Overview
The Human Resource Management Information System (HRMIS) now implements a **tiered annual leave credit system** based on years of service. This ensures that new staff receive fewer annual leave days than veteran staff, which is standard practice in Malaysian employment and globally.

---

## 📊 Annual Leave Tier Structure

| Service Years | Annual Leave Days | Employee Category |
|---------------|-------------------|-------------------|
| **0-2 years** | 8 days | New employees |
| **2-5 years** | 12 days | Junior employees |
| **5-10 years** | 14 days | Mid-level employees |
| **10-15 years** | 16 days | Senior employees |
| **15+ years** | 18 days | Veteran employees |

---

## 🔧 How It Works

### Automatic Calculation
When assigning leave types to an employee, the system:

1. **Fetches Employee Data**: Retrieves `date_created` and `gender` from `tblemployees`
2. **Calculates Years of Service**: Uses current date minus employment date
3. **Determines Tier**: Matches years of service to appropriate tier
4. **Assigns Credits**: Automatically assigns the correct number of annual leave days

### Special Cases

#### First Year Employees (Prorated)
- Employees with less than 1 year of service receive **prorated annual leave**
- Formula: `8 days × (months worked / 12)`
- Minimum: 2 days (for employees who have worked at least 1 month)
- Example: 6 months of service = 4 days annual leave

#### Gender-Specific Leave
- **Maternity Leave**: Only assigned to female employees
- **Paternity Leave**: Only assigned to male employees
- Other leave types: Assigned to all employees regardless of gender

---

## 📁 Files Involved

### 1. `includes/leave_credit_calculator.php`
**Purpose**: Core calculation logic for leave credits

**Key Functions**:
- `calculateAnnualLeaveCredits($dateCreated)` - Calculates annual leave based on employment date
- `getLeaveCreditsForEmployee($leaveTypeId, $leaveTypeName, $defaultDays, $dateCreated, $gender)` - Gets appropriate credits for any leave type
- `getYearsOfService($dateCreated)` - Calculates years of service
- `getServiceTier($dateCreated)` - Returns service tier description
- `getAnnualLeaveBreakdown()` - Returns array of all tiers and their allocations

### 2. `admin/staff_functions.php`
**Purpose**: Handles leave type assignment to employees

**Modified Function**: `assignLeaveTypes($employeeId, $leaveTypes)`

**What Changed**:
- Now includes `leave_credit_calculator.php`
- Fetches employee's `date_created` and `gender`
- Calls `getLeaveCreditsForEmployee()` for each leave type
- Assigns calculated credits instead of default credits
- Skips gender-inappropriate leave types (e.g., maternity for males)

### 3. `database/update_annual_leave_credits.php`
**Purpose**: One-time script to update existing employees' annual leave

**What It Does**:
- Fetches all employees from database
- Calculates appropriate annual leave for each based on years of service
- Updates `employee_leave_types` table with new credits
- Displays detailed report of all changes
- Shows tier breakdown and summary statistics

---

## 🚀 Implementation Steps

### Step 1: Update Existing Employees
Run the update script to recalculate annual leave for all existing employees:

```
http://localhost/leave_portal/database/update_annual_leave_credits.php
```

**What to expect**:
- ✅ List of all employees with their service years
- ✅ Old vs new annual leave credits
- ✅ Update status for each employee
- ✅ Summary statistics

### Step 2: Assign Leave to New Employees
When assigning leave types to new employees:

1. Go to **Admin Dashboard** → **Staff Management**
2. Click on an employee
3. Click **"Manage Leave Credits"** button
4. Select leave types to assign (including Annual Leave)
5. Click **"Assign Leave Types"**

**The system will automatically**:
- Calculate appropriate annual leave based on their employment date
- Assign gender-specific leave types correctly
- Use default credits for other leave types

### Step 3: Verify the Changes
Check employee leave credits:

1. Go to **Staff Management**
2. View employee details
3. Check **"Leave Credits"** section
4. Verify annual leave matches their service tier

---

## 💡 Examples

### Example 1: New Employee (3 months service)
- **Employment Date**: October 1, 2025
- **Current Date**: January 26, 2026
- **Years of Service**: 0.3 years (3 months)
- **Tier**: 0-2 years
- **Calculation**: 8 days × (3/12) = 2 days
- **Annual Leave Assigned**: **2 days** (prorated minimum)

### Example 2: Junior Employee (3 years service)
- **Employment Date**: January 26, 2023
- **Current Date**: January 26, 2026
- **Years of Service**: 3.0 years
- **Tier**: 2-5 years
- **Annual Leave Assigned**: **12 days**

### Example 3: Senior Employee (12 years service)
- **Employment Date**: January 26, 2014
- **Current Date**: January 26, 2026
- **Years of Service**: 12.0 years
- **Tier**: 10-15 years
- **Annual Leave Assigned**: **16 days**

### Example 4: Veteran Employee (20 years service)
- **Employment Date**: January 26, 2006
- **Current Date**: January 26, 2026
- **Years of Service**: 20.0 years
- **Tier**: 15+ years
- **Annual Leave Assigned**: **18 days**

---

## 🔄 Annual Leave Progression

An employee's annual leave will automatically increase as they gain more years of service:

| Year | Service Years | Annual Leave | Change |
|------|---------------|--------------|--------|
| 2026 | 0.5 years | 4 days | Initial (prorated) |
| 2027 | 1.5 years | 8 days | Full first tier |
| 2028 | 2.5 years | 12 days | ⬆️ +4 days (promoted to junior) |
| 2031 | 5.5 years | 14 days | ⬆️ +2 days (promoted to mid-level) |
| 2036 | 10.5 years | 16 days | ⬆️ +2 days (promoted to senior) |
| 2041 | 15.5 years | 18 days | ⬆️ +2 days (promoted to veteran) |

**Note**: To update credits when employees move to a new tier, re-assign their leave types through Staff Management.

---

## ⚙️ Customization

### Modify Tier Structure
Edit `includes/leave_credit_calculator.php` → `calculateAnnualLeaveCredits()` function:

```php
if ($yearsOfService < 2) {
    $annualLeave = 8;  // Change this value
} elseif ($yearsOfService >= 2 && $yearsOfService < 5) {
    $annualLeave = 12;  // Change this value
}
// ... etc
```

### Add More Tiers
Add additional conditions in the same function:

```php
} elseif ($yearsOfService >= 20 && $yearsOfService < 25) {
    $annualLeave = 20;  // New tier for 20-25 years
} elseif ($yearsOfService >= 25) {
    $annualLeave = 22;  // New tier for 25+ years
}
```

### Change Prorated Calculation
Modify the prorated section:

```php
if ($yearsOfService == 0) {
    $annualLeave = floor(8 * ($monthsOfService / 12));
    // Change minimum days or calculation method here
}
```

---

## 📋 Database Schema

### `tblemployees` Table
- **`date_created`** (datetime): Used to calculate years of service
- **`gender`** (enum): Used for gender-specific leave types

### `employee_leave_types` Table
- **`emp_id`** (int): Employee ID
- **`leave_type_id`** (int): Leave type ID
- **`available_days`** (int): Calculated leave credits (not default from tblleavetype)

### `tblleavetype` Table
- **`assign_days`** (int): Default/maximum days (used for non-annual leave types)

---

## ✅ Benefits

1. **Fair and Transparent**: Clear progression based on service years
2. **Automatic**: No manual calculation needed
3. **Compliant**: Follows Malaysian employment standards
4. **Flexible**: Easy to customize tiers and allocations
5. **Gender-Aware**: Automatically handles gender-specific leave types
6. **Prorated**: Fair treatment for first-year employees

---

## 🔍 Troubleshooting

### Issue: Employee has wrong annual leave credits
**Solution**: Re-assign leave types through Staff Management to recalculate

### Issue: New employee shows 0 days annual leave
**Possible Causes**:
- Employment date is in the future
- Employment date is missing
- Less than 1 month of service

**Solution**: Check `date_created` field in `tblemployees` table

### Issue: Annual leave not updating when employee gains more years
**Solution**: This is by design. Re-assign leave types annually or when employee reaches new tier

---

## 📞 Support

For questions or issues with the tiered annual leave system:
1. Check this guide first
2. Review `includes/leave_credit_calculator.php` for calculation logic
3. Run `database/update_annual_leave_credits.php` to see current allocations
4. Contact HR or system administrator

---

**Last Updated**: January 2026  
**Version**: 1.0  
**Author**: LMS Development Team

