-- ============================================
-- UNIVERSITY APPLICATION SYSTEM DATABASE
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS university_applications 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Use the database
USE university_applications;

-- Create applicants table
CREATE TABLE IF NOT EXISTS applicants (
    applicant_id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    gender ENUM('Male', 'Female', 'Other', 'Prefer not to say') NOT NULL,
    program VARCHAR(100) NOT NULL,
    qualification VARCHAR(100) NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_application_date (application_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample query to verify table structure
DESCRIBE applicants;

-- Sample query to view all applications
-- SELECT * FROM applicants ORDER BY application_date DESC;