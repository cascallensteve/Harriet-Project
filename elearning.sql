-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 10:43 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin-course`
--

CREATE TABLE `admin-course` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin-course`
--

INSERT INTO `admin-course` (`id`, `username`, `password`, `creationDate`, `updationDate`) VALUES
(1, 'admin', 'f925916e2754e5e03f75dd58a5733251', '2022-01-31 16:21:18', '2022-01-31 16:21:18'),
(1, 'admin', 'f925916e2754e5e03f75dd58a5733251', '2022-01-31 16:21:18', '2022-01-31 16:21:18'),
(1, 'admin', 'f925916e2754e5e03f75dd58a5733251', '2022-01-31 16:21:18', '2022-01-31 16:21:18'),
(1, 'admin', 'f925916e2754e5e03f75dd58a5733251', '2022-01-31 16:21:18', '2022-01-31 16:21:18');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `last_login_ip` varchar(50) DEFAULT NULL,
  `last_device` varchar(255) DEFAULT NULL,
  `last_updated` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `linkedin` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_username`, `password`, `email`, `phone`, `avatar`, `facebook`, `twitter`, `address`, `last_login_ip`, `last_device`, `last_updated`, `created_at`, `linkedin`) VALUES
(1, 'steve', '12345678', 'cascallensteve@gmail.com', '0793515066', '', '', '', '32', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36', '2025-03-20 11:42:27', '2025-02-23 07:36:50', ''),
(2, 'cascallen', 'stevoh2020', 'cascallensteve@gmail.com', '0793515066', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-25 10:38:55', NULL),
(3, 'cascallensteve', 'stevoh2020', 'cascallensteve@gmail.com', '0793515066', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-02-25 10:40:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admin_details`
--

CREATE TABLE `admin_details` (
  `id` int(11) NOT NULL,
  `admin_username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `last_device` varchar(255) DEFAULT NULL,
  `last_updated` datetime DEFAULT NULL,
  `theme_preference` enum('light','dark') DEFAULT 'light',
  `font_size` enum('small','medium','large') DEFAULT 'medium',
  `notification_email` tinyint(1) DEFAULT 1,
  `notification_sms` tinyint(1) DEFAULT 0,
  `language_preference` varchar(10) DEFAULT 'en',
  `timezone` varchar(50) DEFAULT 'UTC',
  `accessibility_high_contrast` tinyint(1) DEFAULT 0,
  `auto_logout_time` int(11) DEFAULT 30,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_details`
--

INSERT INTO `admin_details` (`id`, `admin_username`, `password`, `email`, `phone`, `address`, `facebook`, `twitter`, `linkedin`, `avatar`, `last_login_ip`, `last_device`, `last_updated`, `theme_preference`, `font_size`, `notification_email`, `notification_sms`, `language_preference`, `timezone`, `accessibility_high_contrast`, `auto_logout_time`, `created_at`) VALUES
(1, 'steve', '$2y$10$..u4.E9sTjKvX9zpO9DMs.CztNg1lQtZ0L4SH3gAozEpNBKHZmp5G', 'cascallensteve@gmail.com', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'light', 'medium', 1, 0, 'en', 'UTC', 0, 30, '2025-03-19 12:59:28'),
(2, 'stevoh', '$2y$10$cnc88fp3MlXAFGxJkj3oOeFx2n8L0TyyH3PCgnh4BloJ/FJNsNB9O', 'cascallensteve9@gmail.com', '0793515066', '32', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'light', 'medium', 1, 0, 'en', 'UTC', 0, 30, '2025-03-19 12:59:28'),
(3, 'harriet', '$2y$10$3dO6dedLs2kzvm0twrwTHel19lWQUK./BNqzDwyAtRzmNgJy0o3zq', 'harrietmercy@gmail.com', '0793515066', '32', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'light', 'medium', 1, 0, 'en', 'UTC', 0, 30, '2025-03-19 12:59:28'),
(4, '', '$2y$10$fOnQYf4UusFMBnoibYaaFuvvHZ/q6qbj31fzj15uZVJNMmlTSN0V6', 'cascallensteve9@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'light', 'medium', 1, 0, 'en', 'UTC', 0, 30, '2025-03-19 21:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `due_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','Submitted') DEFAULT 'Pending',
  `assignment_id` varchar(255) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`id`, `title`, `description`, `due_date`, `created_at`, `status`, `assignment_id`, `course_id`) VALUES
(0, 'Introductiion tom learning paths', '<p>all the names are there</p>', '2025-10-18', '2025-10-26 18:47:21', 'Pending', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
  `courseCode` varchar(255) DEFAULT NULL,
  `courseName` varchar(255) DEFAULT NULL,
  `courseUnit` varchar(255) DEFAULT NULL,
  `noofSeats` int(11) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `courseCode`, `courseName`, `courseUnit`, `noofSeats`, `creationDate`, `updationDate`) VALUES
(1, 'PHP01', 'PHP', '5', 10, '2022-02-10 17:23:28', NULL),
(2, 'C001', 'C++', '12', 25, '2022-02-11 00:52:46', '11-02-2022 06:23:06 AM');

-- --------------------------------------------------------

--
-- Table structure for table `courseenrolls`
--

CREATE TABLE `courseenrolls` (
  `id` int(11) NOT NULL,
  `studentRegno` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `session` int(11) DEFAULT NULL,
  `department` int(11) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `course` int(11) DEFAULT NULL,
  `enrollDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `courseenrolls`
--

INSERT INTO `courseenrolls` (`id`, `studentRegno`, `pincode`, `session`, `department`, `level`, `semester`, `course`, `enrollDate`) VALUES
(1, '10806121', '822894', 1, 1, 2, 3, 1, '2022-02-11 00:59:33'),
(2, '10806121', '822894', 1, 1, 1, 2, 2, '2022-02-11 01:01:07');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `instructor` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `rating` float DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `unit_code` varchar(10) NOT NULL,
  `unit_value` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_registrations`
--

CREATE TABLE `course_registrations` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `id` int(11) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`id`, `department`, `creationDate`) VALUES
(1, 'IT', '2022-02-10 17:23:04'),
(2, 'HR', '2022-02-10 17:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `exam_name` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `exam_date` date NOT NULL,
  `duration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `exam_name`, `course`, `exam_date`, `duration`) VALUES
(0, 'Mathematics', 'computer science', '2025-03-06', 12);

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `total_fees` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `balance_due` decimal(10,2) NOT NULL,
  `semester_intake` varchar(50) NOT NULL,
  `payment_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_id`, `student_name`, `email`, `total_fees`, `amount_paid`, `balance_due`, `semester_intake`, `payment_date`) VALUES
(1, '42948377', '', '', 10000.00, 1000.00, 0.00, '', '2025-03-23'),
(2, '42948377', '', '', 10000.00, 1000.00, 9000.00, '', '2025-03-23'),
(3, '42948377', '', '', 10000.00, 1000.00, 9000.00, '', '2025-03-23'),
(4, '42948377', '', '', 10000.00, 1000.00, 9000.00, '', '2025-03-23'),
(5, '42948377', '', '', 12000.00, 1000.00, 11000.00, 'june', '2025-03-23'),
(6, '42948377', '', '', 1000.00, 21.00, 979.00, 'june', '2025-03-23');

-- --------------------------------------------------------

--
-- Table structure for table `fee_audit_log`
--

CREATE TABLE `fee_audit_log` (
  `id` int(11) NOT NULL,
  `student_fee_id` int(11) DEFAULT NULL,
  `student_id` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL COMMENT 'Create, Update, Delete, Payment',
  `old_value` text DEFAULT NULL,
  `new_value` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `change_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_categories`
--

CREATE TABLE `fee_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `category` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `default_amount` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_categories`
--

INSERT INTO `fee_categories` (`id`, `category_name`, `description`, `created_at`, `category`, `amount`, `default_amount`, `is_active`) VALUES
(1, 'Tuition', 'Main tuition fees for courses', '2025-10-26 19:34:53', '', 0.00, NULL, 1),
(2, 'Registration', 'Student registration and enrollment fees', '2025-10-26 19:34:53', '', 0.00, NULL, 1),
(3, 'Library', 'Library access and resource fees', '2025-10-26 19:34:53', '', 0.00, NULL, 1),
(4, 'Laboratory', 'Laboratory and practical session fees', '2025-10-26 19:34:53', '', 0.00, NULL, 1),
(5, 'Accommodation', 'Hostel and accommodation fees', '2025-10-26 19:34:53', '', 0.00, NULL, 1),
(6, 'Other', 'Miscellaneous fees', '2025-10-26 19:34:53', '', 0.00, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `fee_payments`
--

CREATE TABLE `fee_payments` (
  `id` int(11) NOT NULL,
  `student_fee_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(50) DEFAULT NULL COMMENT 'Cash, Bank Transfer, Mobile Money, Check',
  `transaction_id` varchar(100) DEFAULT NULL,
  `receipt_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_reminders`
--

CREATE TABLE `fee_reminders` (
  `id` int(11) NOT NULL,
  `student_fee_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `reminder_type` varchar(50) DEFAULT NULL COMMENT 'Email, SMS, In-App',
  `reminder_date` date NOT NULL,
  `is_sent` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_waivers`
--

CREATE TABLE `fee_waivers` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_fee_id` int(11) DEFAULT NULL,
  `waiver_amount` decimal(10,2) NOT NULL,
  `waiver_reason` text NOT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approval_date` date DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending' COMMENT 'Pending, Approved, Rejected',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id` int(11) NOT NULL,
  `level` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id`, `level`, `creationDate`) VALUES
(1, '1', '2022-02-11 00:59:02'),
(2, '2', '2022-02-11 00:59:02'),
(3, '3', '2022-02-11 00:59:09'),
(1, '1', '2022-02-11 00:59:02'),
(2, '2', '2022-02-11 00:59:02'),
(3, '3', '2022-02-11 00:59:09');

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `login_time` datetime NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `device_info` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `newstitle` varchar(255) DEFAULT NULL,
  `newsDescription` mediumtext DEFAULT NULL,
  `postingDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `newstitle`, `newsDescription`, `postingDate`) VALUES
(2, 'Test News', 'This is for testing. This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.', '2022-02-10 17:36:50'),
(3, 'New Course Started C#', 'This is sample text for testing.', '2022-02-11 00:54:38'),
(2, 'Test News', 'This is for testing. This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.This is for testing.', '2022-02-10 17:36:50'),
(3, 'New Course Started C#', 'This is sample text for testing.', '2022-02-11 00:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `on_offer_units`
--

CREATE TABLE `on_offer_units` (
  `unit_id` int(11) NOT NULL,
  `unit_code` varchar(20) NOT NULL,
  `unit_name` varchar(100) NOT NULL,
  `lecturer_name` varchar(100) NOT NULL,
  `semester` varchar(20) NOT NULL,
  `is_published` tinyint(1) DEFAULT 0,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `on_offer_units`
--

INSERT INTO `on_offer_units` (`unit_id`, `unit_code`, `unit_name`, `lecturer_name`, `semester`, `is_published`, `id`) VALUES
(6, 'BIT3143', 'PROGRAMMING WITH jAVA', 'oribo michael', 'may august', 1, 4),
(1, 'becd', 'Computer architecture', 'oribo', 'may august', 1, 5),
(5, 'BECD41222', 'computer architecture', 'oribo michael', 'may august', 1, 7),
(6, 'BIT3143', 'PROGRAMMING WITH jAVA', 'oribo michael', 'may august', 1, 8),
(0, 'bit3106', 'programming', '', '2nd', 1, 9),
(0, 'bit3106', 'programming', '', '2nd', 1, 10),
(0, 'bit3106', 'programming', '', '2nd', 1, 11);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`) VALUES
(1, 'cascallensteve@gmail.com', 'd8f8d4de0fef592045e98e80f7666c0f67da4af3a40220955b6c87373cf62bb9', '2025-03-19 18:35:55'),
(2, 'cascallensteve@gmail.com', 'c3ad8611d0abd0dd68002093e3a197d5d61189cb47fbd92775351afdd69b58a9', '2025-03-19 19:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `publications`
--

CREATE TABLE `publications` (
  `id` int(11) NOT NULL,
  `lecturer_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `publication_date` date NOT NULL,
  `publication_year` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `request_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `intake` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `request_type` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `request_details` longtext NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `admin_notes` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`request_id`, `student_id`, `full_name`, `email`, `intake`, `course`, `request_type`, `department`, `request_details`, `status`, `admin_notes`, `created_at`, `updated_at`, `resolved_at`) VALUES
(1, '42948378', 'kavoji colins', 'cascallensteve@gmail.com', '2024', 'computer sciece', 'Other', 'infromation tehnology', 'i want to bring some suggestions', 'Pending', NULL, '2025-10-28 05:53:54', '2025-10-28 05:53:54', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `school_info`
--

CREATE TABLE `school_info` (
  `id` int(11) NOT NULL,
  `school_name` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `contact_number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `semester`
--

CREATE TABLE `semester` (
  `id` int(11) NOT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `semester`
--

INSERT INTO `semester` (`id`, `semester`, `creationDate`, `updationDate`) VALUES
(1, '1', '2022-02-10 17:22:49', NULL),
(2, '2', '2022-02-10 17:22:55', NULL),
(3, '3', '2022-02-11 00:51:43', NULL),
(1, '1', '2022-02-10 17:22:49', NULL),
(2, '2', '2022-02-10 17:22:55', NULL),
(3, '3', '2022-02-11 00:51:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `semester_fees`
--

CREATE TABLE `semester_fees` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `total_fees` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `balance_due` decimal(10,2) GENERATED ALWAYS AS (`total_fees` - `amount_paid`) STORED,
  `semester` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `session`
--

CREATE TABLE `session` (
  `id` int(11) NOT NULL,
  `session` varchar(255) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `session`
--

INSERT INTO `session` (`id`, `session`, `creationDate`) VALUES
(1, '2022', '2022-02-10 17:10:59'),
(1, '2022', '2022-02-10 17:10:59');

-- --------------------------------------------------------

--
-- Table structure for table `standard_fees`
--

CREATE TABLE `standard_fees` (
  `id` int(11) NOT NULL,
  `course` varchar(100) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `fee_amount` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `course` varchar(100) NOT NULL,
  `intake` varchar(50) NOT NULL,
  `admission_date` date NOT NULL DEFAULT curdate(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `full_name`, `email`, `course`, `intake`, `admission_date`, `password`) VALUES
(1, '42948378', 'kavoji colins', 'cascallensteve@gmail.com', 'computer sciece', '2024', '2025-02-10', '$2y$10$l8pZ.Gp8SL/ro/6RFkwHcOoT8M1tCxVCYDhPR962kxcAVj4XZlgpO'),
(2, '42948377', 'mary Njuguna', 'cascallensteve9@gmail.com', 'Diploma in Orthopedic Technology', 'May', '2025-02-12', '$2y$10$5XA5T0sNfefi9HZKMtn4y.fTCjSkeZaUxDE4X5dpYOwr4JRq9iiVm'),
(3, 'BSCCS/2023/52784', 'Harriet Mercy', 'mercyharriet@gmail.com', 'Diploma in Pharmacy', 'May', '2025-02-13', '$2y$10$tIlCkIwvqRQpUvpZ7.GTgetbTVMhT.oPvaASplOwU/gIyYhcy5ze.'),
(4, '436721372', 'Ryan Wahome', 'rhyanmewahome@gmail.com', 'Diploma in Radiography & Imaging', 'January', '2026-08-29', '$2y$10$uFU3cZnhq0dmbkY6cddPFelc2ZMRtFoYW8amOjgI655EgQLsnsDTK'),
(5, 'e442423', 'nancy nderitu', 'nancynderitu@gmail.com', 'Diploma in Nursing', 'January', '2025-08-29', '$2y$10$5M8SvrYfm/HS324NcSFeq.S4ds9zfZTVW4X/aRgfvOisGrPSTfOnW'),
(6, '1234567', 'wesly Nderitu', 'wesleysam@gmail.com', 'Diploma in Orthopedic Technology', 'May', '2025-08-29', '$2y$10$pieXyXi3LdZ.80DOrUjQJecA70Ol0oBWJ2ChB7/3dNEmXWnbNScii'),
(7, '5677839', 'steve cascallen', 'cascallensteve70@gmail.com', 'Diploma in Nursing', 'May', '2025-02-26', '$2y$10$FTtLHbYKhGr2E.w6kRhEWOIU4Ma6KHlbyXADvzDJddncSWs.y90d2'),
(1, '42948378', 'kavoji colins', 'cascallensteve@gmail.com', 'computer sciece', '2024', '2025-02-10', '$2y$10$l8pZ.Gp8SL/ro/6RFkwHcOoT8M1tCxVCYDhPR962kxcAVj4XZlgpO'),
(2, '42948377', 'mary Njuguna', 'cascallensteve9@gmail.com', 'Diploma in Orthopedic Technology', 'May', '2025-02-12', '$2y$10$5XA5T0sNfefi9HZKMtn4y.fTCjSkeZaUxDE4X5dpYOwr4JRq9iiVm'),
(3, 'BSCCS/2023/52784', 'Harriet Mercy', 'mercyharriet@gmail.com', 'Diploma in Pharmacy', 'May', '2025-02-13', '$2y$10$tIlCkIwvqRQpUvpZ7.GTgetbTVMhT.oPvaASplOwU/gIyYhcy5ze.'),
(4, '436721372', 'Ryan Wahome', 'rhyanmewahome@gmail.com', 'Diploma in Radiography & Imaging', 'January', '2026-08-29', '$2y$10$uFU3cZnhq0dmbkY6cddPFelc2ZMRtFoYW8amOjgI655EgQLsnsDTK'),
(5, 'e442423', 'nancy nderitu', 'nancynderitu@gmail.com', 'Diploma in Nursing', 'January', '2025-08-29', '$2y$10$5M8SvrYfm/HS324NcSFeq.S4ds9zfZTVW4X/aRgfvOisGrPSTfOnW'),
(6, '1234567', 'wesly Nderitu', 'wesleysam@gmail.com', 'Diploma in Orthopedic Technology', 'May', '2025-08-29', '$2y$10$pieXyXi3LdZ.80DOrUjQJecA70Ol0oBWJ2ChB7/3dNEmXWnbNScii'),
(7, '5677839', 'steve cascallen', 'cascallensteve70@gmail.com', 'Diploma in Nursing', 'May', '2025-02-26', '$2y$10$FTtLHbYKhGr2E.w6kRhEWOIU4Ma6KHlbyXADvzDJddncSWs.y90d2'),
(0, 'cascallensteve9@gmail.com', 'james otieno', 'otienojames@gmail.com', 'Diploma in Health Records & Information', 'December', '2025-05-28', '$2y$10$6Nb19Xyf1lvTCyuADKZl0OluLqswTeOndwmPHXJ53SuLzBcuC8c02'),
(0, '1234556', 'Denis Kihare', 'denokihare@gmail.com', 'Diploma in Community Health Nursing', 'December', '2025-03-21', '$2y$10$UaR1.IUIfRbPiNB.cOHJIe8LQInyUwguUpiW.iiqjCTi1VlGvOCie');

-- --------------------------------------------------------

--
-- Table structure for table `students-course`
--

CREATE TABLE `students-course` (
  `StudentRegno` varchar(255) NOT NULL,
  `studentPhoto` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `studentName` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `session` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `semester` varchar(255) DEFAULT NULL,
  `cgpa` decimal(10,2) DEFAULT NULL,
  `creationdate` timestamp NULL DEFAULT current_timestamp(),
  `updationDate` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `total_fees` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance_due` decimal(10,2) NOT NULL,
  `fee_type` varchar(50) NOT NULL COMMENT 'Tuition, Registration, Library, Laboratory, Accommodation, Other',
  `payment_status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending, Partial, Paid, Overdue',
  `due_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_fees`
--

INSERT INTO `student_fees` (`id`, `student_id`, `student_name`, `email`, `total_fees`, `amount_paid`, `balance_due`, `fee_type`, `payment_status`, `due_date`, `created_at`, `updated_at`) VALUES
(1, 'e442423', 'nancy nderitu', 'nancynderitu@gmail.com', 2000.00, 300.00, 1700.00, 'Tuition', 'Partial', '2025-10-02', '2025-10-26 19:42:01', '2025-10-26 19:42:01');

-- --------------------------------------------------------

--
-- Table structure for table `student_logins`
--

CREATE TABLE `student_logins` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `login_time` datetime DEFAULT current_timestamp(),
  `logout_time` datetime DEFAULT NULL,
  `session_duration` time DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `device_type` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_units`
--

CREATE TABLE `student_units` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `unit_code` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timetables`
--

CREATE TABLE `timetables` (
  `id` int(11) NOT NULL,
  `course` varchar(255) NOT NULL,
  `day` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL,
  `unit_code` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `unit_id` int(11) NOT NULL,
  `unit_code` varchar(20) NOT NULL,
  `unit_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `university_info`
--

CREATE TABLE `university_info` (
  `id` int(11) NOT NULL,
  `university_name` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `contact_email` varchar(100) NOT NULL,
  `contact_phone` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` int(11) NOT NULL,
  `studentRegno` varchar(255) DEFAULT NULL,
  `userip` binary(16) DEFAULT NULL,
  `loginTime` timestamp NULL DEFAULT current_timestamp(),
  `logout` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `studentRegno`, `userip`, `loginTime`, `logout`, `status`) VALUES
(1, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:55:07', NULL, 1),
(2, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:57:00', NULL, 1),
(3, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:57:22', '11-02-2022 06:31:26 AM', 1),
(1, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:55:07', NULL, 1),
(2, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:57:00', NULL, 1),
(3, '10806121', 0x3a3a3100000000000000000000000000, '2022-02-11 00:57:22', '11-02-2022 06:31:26 AM', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_username` (`admin_username`);

--
-- Indexes for table `admin_details`
--
ALTER TABLE `admin_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courseenrolls`
--
ALTER TABLE `courseenrolls`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_code` (`unit_code`);

--
-- Indexes for table `course_registrations`
--
ALTER TABLE `course_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_audit_log`
--
ALTER TABLE `fee_audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_fee_id` (`student_fee_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `action` (`action`),
  ADD KEY `created_at` (`created_at`);

--
-- Indexes for table `fee_categories`
--
ALTER TABLE `fee_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_fee_id` (`student_fee_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `payment_date` (`payment_date`);

--
-- Indexes for table `fee_reminders`
--
ALTER TABLE `fee_reminders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_fee_id` (`student_fee_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `reminder_date` (`reminder_date`);

--
-- Indexes for table `fee_waivers`
--
ALTER TABLE `fee_waivers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `student_fee_id` (`student_fee_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `on_offer_units`
--
ALTER TABLE `on_offer_units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `publications`
--
ALTER TABLE `publications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_request_type` (`request_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `school_info`
--
ALTER TABLE `school_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `semester_fees`
--
ALTER TABLE `semester_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `standard_fees`
--
ALTER TABLE `standard_fees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_semester` (`course`,`semester`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_fee_type` (`student_id`,`fee_type`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `payment_status` (`payment_status`),
  ADD KEY `fee_type` (`fee_type`),
  ADD KEY `due_date` (`due_date`);

--
-- Indexes for table `university_info`
--
ALTER TABLE `university_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_details`
--
ALTER TABLE `admin_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fee_audit_log`
--
ALTER TABLE `fee_audit_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_categories`
--
ALTER TABLE `fee_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `fee_payments`
--
ALTER TABLE `fee_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_reminders`
--
ALTER TABLE `fee_reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fee_waivers`
--
ALTER TABLE `fee_waivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `on_offer_units`
--
ALTER TABLE `on_offer_units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `publications`
--
ALTER TABLE `publications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `school_info`
--
ALTER TABLE `school_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `semester_fees`
--
ALTER TABLE `semester_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `standard_fees`
--
ALTER TABLE `standard_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `university_info`
--
ALTER TABLE `university_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD CONSTRAINT `fee_payments_ibfk_1` FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fee_reminders`
--
ALTER TABLE `fee_reminders`
  ADD CONSTRAINT `fee_reminders_ibfk_1` FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fee_waivers`
--
ALTER TABLE `fee_waivers`
  ADD CONSTRAINT `fee_waivers_ibfk_1` FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `login_history`
--
ALTER TABLE `login_history`
  ADD CONSTRAINT `login_history_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
