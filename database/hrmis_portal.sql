-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 27, 2026 at 05:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hrmis_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', '2020-11-03 05:55:30');

-- --------------------------------------------------------

--
-- Table structure for table `employee_leave_types`
--

CREATE TABLE `employee_leave_types` (
  `id` int NOT NULL,
  `emp_id` int NOT NULL,
  `leave_type_id` int NOT NULL,
  `available_days` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_leave_types`
--

INSERT INTO `employee_leave_types` (`id`, `emp_id`, `leave_type_id`, `available_days`) VALUES
(1, 2, 1, 6),
(2, 2, 2, 14),
(3, 2, 3, 59),
(4, 2, 5, 7),
(5, 2, 6, 5),
(6, 2, 7, 3),
(7, 2, 8, 5),
(8, 2, 9, 30),
(9, 2, 10, 3),
(10, 2, 11, 10),
(11, 2, 12, 12),
(12, 3, 1, 7),
(13, 3, 2, 14),
(14, 3, 3, 60),
(15, 3, 5, 7),
(16, 3, 6, 5),
(17, 3, 7, 3),
(18, 3, 8, 5),
(19, 3, 9, 30),
(20, 3, 10, 3),
(21, 3, 11, 10),
(22, 3, 12, 12),
(23, 4, 1, 0),
(24, 4, 2, 14),
(25, 4, 3, 60),
(26, 4, 4, 98),
(27, 4, 6, 5),
(28, 4, 7, -1),
(29, 4, 8, 5),
(30, 4, 9, 30),
(31, 4, 10, 3),
(32, 4, 11, 10),
(33, 4, 12, 12),
(34, 1, 1, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tblattendance`
--

CREATE TABLE `tblattendance` (
  `attendance_id` int NOT NULL,
  `staff_id` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `time_in` time NOT NULL,
  `time_out` time DEFAULT NULL,
  `total_hours` time GENERATED ALWAYS AS (timediff(`time_out`,`time_in`)) STORED,
  `status` varchar(10) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblattendance`
--

INSERT INTO `tblattendance` (`attendance_id`, `staff_id`, `date`, `time_in`, `time_out`, `status`) VALUES
(2, 'LLM 001', '2024-08-15', '05:43:39', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbldepartments`
--

CREATE TABLE `tbldepartments` (
  `id` int NOT NULL,
  `department_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `department_desc` text COLLATE utf8mb4_general_ci,
  `creation_date` datetime NOT NULL,
  `last_modified_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbldepartments`
--

INSERT INTO `tbldepartments` (`id`, `department_name`, `department_desc`, `creation_date`, `last_modified_date`) VALUES
(1, 'Engineering', 'Developing and building solutions', '2024-08-05 21:59:01', NULL),
(2, 'Human Resources', 'Managing the workflows', '2024-08-05 21:59:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tblemployees`
--

CREATE TABLE `tblemployees` (
  `emp_id` int NOT NULL,
  `department` int NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `middle_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `designation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email_id` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `gender` enum('Male','Female','Other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `staff_id` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `is_supervisor` int NOT NULL DEFAULT '0',
  `password_reset` tinyint(1) NOT NULL DEFAULT '0',
  `lock_unlock` tinyint(1) NOT NULL DEFAULT '0',
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `supervisor_id` int DEFAULT NULL,
  `can_be_assigned` enum('YES','NO') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'YES'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblemployees`
--

INSERT INTO `tblemployees` (`emp_id`, `department`, `first_name`, `last_name`, `middle_name`, `phone_number`, `designation`, `email_id`, `password`, `gender`, `image_path`, `role`, `staff_id`, `is_supervisor`, `password_reset`, `lock_unlock`, `date_created`, `supervisor_id`, `can_be_assigned`) VALUES
(1, 2, 'Naim', 'Danial', '', '000000000', 'Managing Director', 'admin@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Male', '../uploads/images/user.jpg', 'Admin', 'LLM 001', 1, 1, 0, '2024-08-05 22:02:37', NULL, 'NO'),
(2, 1, 'Mikeal', 'Hafiz', '', '0000000001', 'Mobile App Developer', 'mike@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Male', '../uploads/images/user.jpg', 'Staff', 'LLM 002', 0, 1, 0, '2024-08-11 09:21:32', 3, 'YES'),
(3, 1, 'Burhan', 'Gafa', '', '0000000011', 'Senior Mobile App Developer', 'bridget@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Female', '../uploads/images/user.jpg', 'Staff', 'LLM 003', 1, 1, 0, '2024-08-11 19:56:20', NULL, 'YES'),
(4, 1, 'Nur Itmiknan', 'Husna', '', '0000000003', 'Mobile App Developer', 'itmiknanhusna@gmail.com', '44ffe44097bbce02fbaa42734e92ae04', 'Female', '../uploads/images/user.jpg', 'Staff', 'LLM 004', 0, 1, 0, '2026-01-26 16:29:28', 3, 'YES');

-- --------------------------------------------------------

--
-- Table structure for table `tblleave`
--

CREATE TABLE `tblleave` (
  `id` int NOT NULL,
  `leave_type_id` int NOT NULL,
  `requested_days` int NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `created_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `leave_status` int NOT NULL DEFAULT '0',
  `empid` int NOT NULL,
  `remarks` text COLLATE utf8mb4_general_ci,
  `sick_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reviewed_by` int DEFAULT NULL,
  `reviewed_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblleave`
--

INSERT INTO `tblleave` (`id`, `leave_type_id`, `requested_days`, `from_date`, `to_date`, `created_date`, `leave_status`, `empid`, `remarks`, `sick_file`, `reviewed_by`, `reviewed_date`) VALUES
(1, 1, 1, '2026-01-27', '2026-01-27', '2026-01-26 17:22:43', 1, 3, '', NULL, 0, '2026-01-27 11:22:14'),
(2, 7, 2, '2026-02-13', '2026-02-16', '2026-01-26 17:40:23', 1, 4, '', NULL, 0, '2026-01-27 11:22:51'),
(3, 3, 1, '2026-01-30', '2026-01-30', '2026-01-27 11:37:56', 1, 2, '', NULL, 0, '2026-01-27 11:38:21'),
(4, 1, 2, '2026-02-10', '2026-02-11', '2026-01-27 11:50:59', 1, 2, '', NULL, 0, '2026-01-27 11:51:21');

-- --------------------------------------------------------

--
-- Table structure for table `tblleavetype`
--

CREATE TABLE `tblleavetype` (
  `id` int NOT NULL,
  `leave_type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `creation_date` datetime NOT NULL,
  `assign_days` int NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblleavetype`
--

INSERT INTO `tblleavetype` (`id`, `leave_type`, `description`, `creation_date`, `assign_days`, `status`) VALUES
(1, 'Annual Leave', 'Paid vacation leave for rest and recreation. Accrued annually based on years of service.', '2024-08-05 22:25:08', 14, 1),
(2, 'Sick Leave', 'Leave for medical illness or injury. Medical certificate required for absences exceeding 2 consecutive days.', '2026-01-26 09:17:51', 14, 1),
(3, 'Hospitalization Leave', 'Extended medical leave for hospitalization. Requires hospital admission documentation.', '2026-01-26 09:17:51', 60, 1),
(4, 'Maternity Leave', 'Leave for female employees for childbirth and postnatal care. As per Employment Act 1955.', '2026-01-26 09:17:51', 98, 1),
(5, 'Paternity Leave', 'Leave for male employees upon birth of child. Supports family bonding and care.', '2026-01-26 09:17:51', 7, 1),
(6, 'Compassionate Leave', 'Leave for bereavement or family emergencies. Granted for death of immediate family members.', '2026-01-26 09:17:51', 5, 1),
(7, 'Marriage Leave', 'Special leave granted for employee\'s own marriage ceremony and related activities.', '2026-01-26 09:17:51', 3, 1),
(8, 'Study Leave', 'Leave for attending examinations or educational programs related to professional development.', '2026-01-26 09:17:51', 5, 1),
(9, 'Unpaid Leave', 'Leave without pay for personal reasons not covered by other leave types. Subject to approval.', '2026-01-26 09:17:51', 30, 1),
(10, 'Emergency Leave', 'Urgent leave for unforeseen emergencies. Requires immediate supervisor approval.', '2026-01-26 09:17:51', 3, 1),
(11, 'Hajj Leave', 'Special leave for Muslim employees to perform Hajj pilgrimage. Once in a lifetime benefit.', '2026-01-26 09:17:51', 10, 1),
(12, 'Replacement Leave', 'Compensatory leave for working on public holidays or rest days. Granted on case-by-case basis.', '2026-01-26 09:17:51', 12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tblnotifications`
--

CREATE TABLE `tblnotifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `sender_id` int DEFAULT NULL,
  `notification_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `link` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblnotifications`
--

INSERT INTO `tblnotifications` (`id`, `user_id`, `sender_id`, `notification_type`, `title`, `message`, `link`, `is_read`, `created_at`) VALUES
(1, 3, 4, 'leave_applied', 'New Leave Application', 'Nur Itmiknan  Husna has applied for Marriage Leave from Feb 13, 2026 to Feb 16, 2026', 'leave_request.php', 0, '2026-01-26 17:40:23'),
(2, 1, 4, 'leave_applied', 'New Leave Application', 'Nur Itmiknan  Husna has applied for Marriage Leave from Feb 13, 2026 to Feb 16, 2026', 'leave_request.php', 0, '2026-01-26 17:40:23'),
(6, 3, 2, 'leave_applied', 'New Leave Application', 'Mikeal  Hafiz has applied for Hospitalization Leave from Jan 30, 2026 to Jan 30, 2026', 'leave_request.php', 0, '2026-01-27 11:37:56'),
(7, 1, 2, 'leave_applied', 'New Leave Application', 'Mikeal  Hafiz has applied for Hospitalization Leave from Jan 30, 2026 to Jan 30, 2026', 'leave_request.php', 0, '2026-01-27 11:37:56'),
(9, 3, 2, 'leave_applied', 'New Leave Application', 'Mikeal  Hafiz has applied for Annual Leave from Feb 10, 2026 to Feb 11, 2026', 'leave_request.php', 0, '2026-01-27 11:50:59'),
(10, 1, 2, 'leave_applied', 'New Leave Application', 'Mikeal  Hafiz has applied for Annual Leave from Feb 10, 2026 to Feb 11, 2026', 'leave_request.php', 0, '2026-01-27 11:50:59'),
(12, 2, 1, 'leave_approved', 'Leave Approved', 'Your Annual Leave from Jan 15, 2026 to Jan 20, 2026 has been approved.', 'my_leave.php', 0, '2026-01-27 12:28:51'),
(13, 2, 1, 'leave_rejected', 'Leave Rejected', 'Your Sick Leave from Jan 25, 2026 to Jan 27, 2026 has been rejected.', 'my_leave.php', 0, '2026-01-27 11:28:51'),
(14, 2, 1, 'task_assigned', 'New Task Assigned', 'You have been assigned a new task: Complete Monthly Report', 'my_task_list.php', 0, '2026-01-27 10:28:51'),
(15, 1, 2, 'leave_applied', 'New Leave Application', 'John Doe has applied for Annual Leave from Feb 01, 2026 to Feb 05, 2026', 'leave_request.php', 0, '2026-01-27 12:28:51'),
(16, 1, 2, 'leave_applied', 'New Leave Application', 'John Doe has applied for Sick Leave from Feb 10, 2026 to Feb 12, 2026', 'leave_request.php', 0, '2026-01-27 11:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbltask`
--

CREATE TABLE `tbltask` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `assigned_to` int NOT NULL,
  `assigned_by` int NOT NULL,
  `status` enum('Pending','In Progress','Completed') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `priority` enum('Low','Medium','High') COLLATE utf8mb4_general_ci DEFAULT 'Medium',
  `start_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbltask`
--

INSERT INTO `tbltask` (`id`, `title`, `description`, `assigned_to`, `assigned_by`, `status`, `priority`, `start_date`, `due_date`, `created_at`, `updated_at`) VALUES
(2, 'Demo Title', '<p><b>Demo </b>app is breaking at <b>login</b></p>', 2, 1, 'Pending', 'Medium', '2024-08-12', '2024-08-16', '2024-08-11 09:42:01', '2024-08-12 18:48:48'),
(3, 'Login Issue', '<p><b>Login&nbsp;</b>app is breaking at <b>login</b></p>', 2, 1, 'Completed', 'Medium', '2024-08-13', '2024-08-19', '2024-08-11 09:42:01', '2024-08-12 18:48:36'),
(5, 'Login Issue', '<p><b>Login&nbsp;</b>app is breaking at <b>login</b></p>', 1, 1, 'Completed', 'Low', '2024-08-13', '2024-08-19', '2024-08-11 09:42:01', '2024-08-11 18:26:53'),
(6, 'App Crashing', '<p><span style=\"color: rgb(100, 107, 107); font-family: __fontSerif_c35935, __fontSerif_Fallback_c35935, serif; font-size: 18px;\"><b>Lorem </b>ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span><br></p>', 3, 1, 'Pending', 'High', '2024-08-13', '2024-08-19', '2024-08-11 19:58:20', '2024-08-11 19:58:20'),
(7, 'Cashout Implementation', '<p><span style=\"color: rgb(100, 107, 107); font-family: __fontSerif_c35935, __fontSerif_Fallback_c35935, serif; font-size: 18px;\">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span><span style=\"font-size: 18px;\">﻿</span><br></p>', 2, 3, 'Pending', 'Medium', '2024-08-14', '2024-08-15', '2024-08-11 20:00:24', '2024-08-12 19:09:33');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_message`
--

CREATE TABLE `tbl_message` (
  `msg_id` int NOT NULL,
  `incoming_msg_id` text NOT NULL,
  `outgoing_msg_id` text NOT NULL,
  `text_message` text NOT NULL,
  `curr_date` text NOT NULL,
  `curr_time` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_message`
--

INSERT INTO `tbl_message` (`msg_id`, `incoming_msg_id`, `outgoing_msg_id`, `text_message`, `curr_date`, `curr_time`) VALUES
(1, '10', '9', 'Hello', 'October 10, 2022 ', '6:04 am'),
(2, '9', '10', 'Hi', 'October 13, 2023 ', '8:37 pm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee_leave_types`
--
ALTER TABLE `employee_leave_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblemployees`
--
ALTER TABLE `tblemployees`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `staff_id` (`staff_id`);

--
-- Indexes for table `tblleave`
--
ALTER TABLE `tblleave`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `tbltask`
--
ALTER TABLE `tbltask`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `assigned_by` (`assigned_by`);

--
-- Indexes for table `tbl_message`
--
ALTER TABLE `tbl_message`
  ADD PRIMARY KEY (`msg_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employee_leave_types`
--
ALTER TABLE `employee_leave_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tblattendance`
--
ALTER TABLE `tblattendance`
  MODIFY `attendance_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbldepartments`
--
ALTER TABLE `tbldepartments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tblemployees`
--
ALTER TABLE `tblemployees`
  MODIFY `emp_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tblleave`
--
ALTER TABLE `tblleave`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tblleavetype`
--
ALTER TABLE `tblleavetype`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbltask`
--
ALTER TABLE `tbltask`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_message`
--
ALTER TABLE `tbl_message`
  MODIFY `msg_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblattendance`
--
ALTER TABLE `tblattendance`
  ADD CONSTRAINT `tblattendance_ibfk_1` FOREIGN KEY (`staff_id`) REFERENCES `tblemployees` (`staff_id`);

--
-- Constraints for table `tblnotifications`
--
ALTER TABLE `tblnotifications`
  ADD CONSTRAINT `tblnotifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tblnotifications_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `tblemployees` (`emp_id`) ON DELETE SET NULL;

--
-- Constraints for table `tbltask`
--
ALTER TABLE `tbltask`
  ADD CONSTRAINT `tbltask_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `tblemployees` (`emp_id`),
  ADD CONSTRAINT `tbltask_ibfk_2` FOREIGN KEY (`assigned_by`) REFERENCES `tblemployees` (`emp_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
