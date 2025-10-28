-- =====================================================
-- FEE MANAGEMENT SYSTEM - SQL DATABASE SETUP
-- =====================================================
-- This SQL script creates the necessary tables for the fee management system
-- Run this in your MySQL database to set up the fee management functionality

-- =====================================================
-- 1. STUDENT FEES TABLE (Main Fee Records)
-- =====================================================
CREATE TABLE IF NOT EXISTS `student_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `total_fees` decimal(10,2) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance_due` decimal(10,2) NOT NULL,
  `fee_type` varchar(50) NOT NULL COMMENT 'Tuition, Registration, Library, Laboratory, Accommodation, Other',
  `payment_status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending, Partial, Paid, Overdue',
  `due_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `payment_status` (`payment_status`),
  KEY `fee_type` (`fee_type`),
  KEY `due_date` (`due_date`),
  UNIQUE KEY `unique_student_fee_type` (`student_id`, `fee_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. FEE CATEGORIES TABLE (Fee Types Configuration)
-- =====================================================
CREATE TABLE IF NOT EXISTS `fee_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) NOT NULL,
  `description` text,
  `default_amount` decimal(10,2),
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. PAYMENT RECORDS TABLE (Track Individual Payments)
-- =====================================================
CREATE TABLE IF NOT EXISTS `fee_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_fee_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `payment_amount` decimal(10,2) NOT NULL,
  `payment_date` date NOT NULL,
  `payment_method` varchar(50) COMMENT 'Cash, Bank Transfer, Mobile Money, Check',
  `transaction_id` varchar(100),
  `receipt_number` varchar(100),
  `notes` text,
  `created_by` int(11),
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_fee_id` (`student_fee_id`),
  KEY `student_id` (`student_id`),
  KEY `payment_date` (`payment_date`),
  FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. FEE REMINDERS TABLE (Track Payment Reminders)
-- =====================================================
CREATE TABLE IF NOT EXISTS `fee_reminders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_fee_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `reminder_type` varchar(50) COMMENT 'Email, SMS, In-App',
  `reminder_date` date NOT NULL,
  `is_sent` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_fee_id` (`student_fee_id`),
  KEY `student_id` (`student_id`),
  KEY `reminder_date` (`reminder_date`),
  FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. SEMESTER FEES TABLE (Semester-based Fee Structure)
-- =====================================================
CREATE TABLE IF NOT EXISTS `semester_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `semester` varchar(50) NOT NULL COMMENT 'Semester 1, Semester 2, etc.',
  `academic_year` varchar(20) NOT NULL COMMENT '2024/2025',
  `course_id` int(11),
  `tuition_fee` decimal(10,2) NOT NULL,
  `registration_fee` decimal(10,2) DEFAULT 0.00,
  `library_fee` decimal(10,2) DEFAULT 0.00,
  `laboratory_fee` decimal(10,2) DEFAULT 0.00,
  `accommodation_fee` decimal(10,2) DEFAULT 0.00,
  `total_fee` decimal(10,2) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `semester` (`semester`),
  KEY `academic_year` (`academic_year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. FEE WAIVERS TABLE (Track Fee Exemptions/Waivers)
-- =====================================================
CREATE TABLE IF NOT EXISTS `fee_waivers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(50) NOT NULL,
  `student_fee_id` int(11),
  `waiver_amount` decimal(10,2) NOT NULL,
  `waiver_reason` text NOT NULL,
  `approved_by` int(11),
  `approval_date` date,
  `status` varchar(20) DEFAULT 'Pending' COMMENT 'Pending, Approved, Rejected',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `student_fee_id` (`student_fee_id`),
  KEY `status` (`status`),
  FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. FEE AUDIT LOG TABLE (Track All Fee Changes)
-- =====================================================
CREATE TABLE IF NOT EXISTS `fee_audit_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_fee_id` int(11),
  `student_id` varchar(50) NOT NULL,
  `action` varchar(50) NOT NULL COMMENT 'Create, Update, Delete, Payment',
  `old_value` text,
  `new_value` text,
  `changed_by` int(11),
  `change_reason` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_fee_id` (`student_fee_id`),
  KEY `student_id` (`student_id`),
  KEY `action` (`action`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DEFAULT FEE CATEGORIES
-- =====================================================
INSERT INTO `fee_categories` (`category_name`, `description`, `default_amount`, `is_active`) VALUES
('Tuition', 'Main tuition fees for courses', NULL, 1),
('Registration', 'Student registration and enrollment fees', NULL, 1),
('Library', 'Library access and resource fees', NULL, 1),
('Laboratory', 'Laboratory and practical session fees', NULL, 1),
('Accommodation', 'Hostel and accommodation fees', NULL, 1),
('Other', 'Miscellaneous fees', NULL, 1);

-- =====================================================
-- USEFUL QUERIES FOR FEE MANAGEMENT
-- =====================================================

-- Query 1: Get all pending fees for a specific student
-- SELECT * FROM student_fees WHERE student_id = 'STU001' AND payment_status IN ('Pending', 'Partial', 'Overdue');

-- Query 2: Get total fees collected by fee type
-- SELECT fee_type, SUM(amount_paid) as total_collected, COUNT(*) as student_count 
-- FROM student_fees GROUP BY fee_type;

-- Query 3: Get students with overdue fees
-- SELECT * FROM student_fees WHERE payment_status = 'Overdue' AND due_date < CURDATE();

-- Query 4: Get payment history for a student
-- SELECT sf.student_name, fp.payment_amount, fp.payment_date, fp.payment_method, fp.receipt_number
-- FROM fee_payments fp
-- JOIN student_fees sf ON fp.student_fee_id = sf.id
-- WHERE fp.student_id = 'STU001'
-- ORDER BY fp.payment_date DESC;

-- Query 5: Get fee summary by semester
-- SELECT semester, academic_year, SUM(total_fee) as total_fees, COUNT(*) as student_count
-- FROM semester_fees
-- GROUP BY semester, academic_year;

-- Query 6: Update balance due after payment
-- UPDATE student_fees SET amount_paid = amount_paid + 5000, balance_due = total_fees - (amount_paid + 5000)
-- WHERE student_id = 'STU001' AND fee_type = 'Tuition';

-- Query 7: Get fee collection statistics
-- SELECT 
--   COUNT(*) as total_records,
--   SUM(total_fees) as total_fees_amount,
--   SUM(amount_paid) as total_paid_amount,
--   SUM(balance_due) as total_balance,
--   ROUND((SUM(amount_paid) / SUM(total_fees)) * 100, 2) as collection_percentage
-- FROM student_fees;

-- =====================================================
-- END OF FEE MANAGEMENT SQL SETUP
-- =====================================================
