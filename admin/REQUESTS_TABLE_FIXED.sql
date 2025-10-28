-- Create Requests Table for Student Requests (FIXED VERSION)
-- This version works with the actual students table structure
-- Uses: student_id, full_name, email, intake, course (NOT year_of_study)

CREATE TABLE IF NOT EXISTS requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(50) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    intake VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    request_type VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    request_details LONGTEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    admin_notes LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    
    INDEX idx_student_id (student_id),
    INDEX idx_status (status),
    INDEX idx_request_type (request_type),
    INDEX idx_created_at (created_at)
);
