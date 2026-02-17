-- Payroll Management Tables
-- Run this script to create all payroll-related database tables

-- Salary Structure Table
CREATE TABLE IF NOT EXISTS `tblsalarystructure` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `basic_salary` decimal(10,2) NOT NULL DEFAULT '0.00',
  `house_allowance` decimal(10,2) DEFAULT '0.00',
  `transport_allowance` decimal(10,2) DEFAULT '0.00',
  `medical_allowance` decimal(10,2) DEFAULT '0.00',
  `other_allowances` decimal(10,2) DEFAULT '0.00',
  `provident_fund` decimal(10,2) DEFAULT '0.00',
  `tax_deduction` decimal(10,2) DEFAULT '0.00',
  `other_deductions` decimal(10,2) DEFAULT '0.00',
  `task_incentive_rate` decimal(10,2) DEFAULT '0.00',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `emp_id` (`emp_id`),
  FOREIGN KEY (`emp_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Employee Deductions Table
CREATE TABLE IF NOT EXISTS `tblemployeedeductions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `deduction_type` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `emp_id` (`emp_id`),
  FOREIGN KEY (`emp_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Payroll Records Table
CREATE TABLE IF NOT EXISTS `tblpayroll` (
  `id` int NOT NULL AUTO_INCREMENT,
  `emp_id` int NOT NULL,
  `payroll_month` int NOT NULL,
  `payroll_year` int NOT NULL,
  `basic_salary` decimal(10,2) DEFAULT '0.00',
  `total_allowances` decimal(10,2) DEFAULT '0.00',
  `total_deductions` decimal(10,2) DEFAULT '0.00',
  `task_incentives` decimal(10,2) DEFAULT '0.00',
  `leave_deductions` decimal(10,2) DEFAULT '0.00',
  `gross_salary` decimal(10,2) DEFAULT '0.00',
  `net_salary` decimal(10,2) DEFAULT '0.00',
  `working_days` int DEFAULT '0',
  `present_days` int DEFAULT '0',
  `absent_days` int DEFAULT '0',
  `leave_days` int DEFAULT '0',
  `status` enum('draft','pending_approval','approved','paid') DEFAULT 'draft',
  `processed_by` int DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_payroll` (`emp_id`,`payroll_month`,`payroll_year`),
  KEY `processed_by` (`processed_by`),
  KEY `approved_by` (`approved_by`),
  FOREIGN KEY (`emp_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE CASCADE,
  FOREIGN KEY (`processed_by`) REFERENCES `tblemployees` (`emp_id`),
  FOREIGN KEY (`approved_by`) REFERENCES `tblemployees` (`emp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Payroll Details Table (Breakdown)
CREATE TABLE IF NOT EXISTS `tblpayrolldetails` (
  `id` int NOT NULL AUTO_INCREMENT,
  `payroll_id` int NOT NULL,
  `detail_type` enum('allowance','deduction','incentive','leave_deduction') NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `payroll_id` (`payroll_id`),
  FOREIGN KEY (`payroll_id`) REFERENCES `tblpayroll` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Payslips Table
CREATE TABLE IF NOT EXISTS `tblpayslips` (
  `id` int NOT NULL AUTO_INCREMENT,
  `payroll_id` int NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `generated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `generated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payroll_id` (`payroll_id`),
  KEY `generated_by` (`generated_by`),
  FOREIGN KEY (`payroll_id`) REFERENCES `tblpayroll` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`generated_by`) REFERENCES `tblemployees` (`emp_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Task Incentives Table
CREATE TABLE IF NOT EXISTS `tbltaskincentives` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` int NOT NULL,
  `emp_id` int NOT NULL,
  `incentive_amount` decimal(10,2) NOT NULL,
  `calculated_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `payroll_month` int DEFAULT NULL,
  `payroll_year` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `emp_id` (`emp_id`),
  FOREIGN KEY (`task_id`) REFERENCES `tbltask` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`emp_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
