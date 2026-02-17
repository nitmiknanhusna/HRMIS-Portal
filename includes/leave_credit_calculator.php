<?php
/**
 * Leave Credit Calculator
 * Calculates leave credits based on years of service and leave type
 */

/**
 * Calculate Annual Leave credits based on years of service
 * 
 * @param string $dateCreated - Employee's date_created from tblemployees
 * @return int - Number of annual leave days
 */
function calculateAnnualLeaveCredits($dateCreated) {
    // Calculate years of service
    $employmentDate = new DateTime($dateCreated);
    $currentDate = new DateTime();
    $interval = $employmentDate->diff($currentDate);
    $yearsOfService = $interval->y;
    $monthsOfService = $interval->m;
    
    // Annual Leave allocation based on years of service (Malaysian standard)
    if ($yearsOfService < 2) {
        // 0-2 years: 8 days
        $annualLeave = 8;
    } elseif ($yearsOfService >= 2 && $yearsOfService < 5) {
        // 2-5 years: 12 days
        $annualLeave = 12;
    } elseif ($yearsOfService >= 5 && $yearsOfService < 10) {
        // 5-10 years: 14 days
        $annualLeave = 14;
    } elseif ($yearsOfService >= 10 && $yearsOfService < 15) {
        // 10-15 years: 16 days
        $annualLeave = 16;
    } else {
        // 15+ years: 18 days
        $annualLeave = 18;
    }
    
    // Prorated for first year (if less than 1 year of service)
    if ($yearsOfService == 0) {
        // Prorated based on months worked
        // Example: 6 months = 8 days * (6/12) = 4 days
        $annualLeave = floor(8 * ($monthsOfService / 12));
        
        // Minimum 2 days for employees who have worked at least 1 month
        if ($monthsOfService >= 1 && $annualLeave < 2) {
            $annualLeave = 2;
        }
    }
    
    return $annualLeave;
}

/**
 * Get leave credits for a specific leave type based on employee details
 * 
 * @param int $leaveTypeId - Leave type ID
 * @param string $leaveTypeName - Leave type name
 * @param int $defaultDays - Default days from tblleavetype
 * @param string $dateCreated - Employee's date_created
 * @param string $gender - Employee's gender
 * @return int - Calculated leave credits
 */
function getLeaveCreditsForEmployee($leaveTypeId, $leaveTypeName, $defaultDays, $dateCreated, $gender = null) {
    // Special handling for Annual Leave - based on years of service
    if (stripos($leaveTypeName, 'Annual') !== false) {
        return calculateAnnualLeaveCredits($dateCreated);
    }
    
    // Special handling for gender-specific leave types
    if (stripos($leaveTypeName, 'Maternity') !== false) {
        // Only assign to female employees
        if ($gender !== 'Female') {
            return 0; // Don't assign maternity leave to non-female employees
        }
    }
    
    if (stripos($leaveTypeName, 'Paternity') !== false) {
        // Only assign to male employees
        if ($gender !== 'Male') {
            return 0; // Don't assign paternity leave to non-male employees
        }
    }
    
    // For all other leave types, return default days
    return $defaultDays;
}

/**
 * Get years of service for an employee
 * 
 * @param string $dateCreated - Employee's date_created
 * @return float - Years of service (with decimal)
 */
function getYearsOfService($dateCreated) {
    $employmentDate = new DateTime($dateCreated);
    $currentDate = new DateTime();
    $interval = $employmentDate->diff($currentDate);
    
    // Calculate total years including months as decimal
    $years = $interval->y + ($interval->m / 12);
    
    return round($years, 2);
}

/**
 * Get service tier description
 * 
 * @param string $dateCreated - Employee's date_created
 * @return string - Service tier description
 */
function getServiceTier($dateCreated) {
    $years = getYearsOfService($dateCreated);
    
    if ($years < 2) {
        return "New Employee (0-2 years)";
    } elseif ($years < 5) {
        return "Junior Employee (2-5 years)";
    } elseif ($years < 10) {
        return "Mid-Level Employee (5-10 years)";
    } elseif ($years < 15) {
        return "Senior Employee (10-15 years)";
    } else {
        return "Veteran Employee (15+ years)";
    }
}

/**
 * Get annual leave breakdown by service years
 * 
 * @return array - Array of service tiers and their annual leave allocation
 */
function getAnnualLeaveBreakdown() {
    return [
        ['tier' => '0-2 years', 'days' => 8, 'description' => 'New employees'],
        ['tier' => '2-5 years', 'days' => 12, 'description' => 'Junior employees'],
        ['tier' => '5-10 years', 'days' => 14, 'description' => 'Mid-level employees'],
        ['tier' => '10-15 years', 'days' => 16, 'description' => 'Senior employees'],
        ['tier' => '15+ years', 'days' => 18, 'description' => 'Veteran employees']
    ];
}

?>

