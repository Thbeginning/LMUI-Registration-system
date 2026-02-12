-- Database Schema for LMUI Smart Gateway
-- Supports: Student Registration, Asynchronous Payment Verification, Progress Tracking

CREATE DATABASE IF NOT EXISTS `lmui_db`;
USE `lmui_db`;

-- Users Table (Admins and Students)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE, -- Can be matricule or email
    `password` VARCHAR(255) NOT NULL, -- Hashed password
    `role` ENUM('student', 'admin') DEFAULT 'student',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students Table (Detailed Profile Data)
-- Corresponds to the digital application form sections
CREATE TABLE IF NOT EXISTS `students` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL UNIQUE,
    -- Bio-Data
    `full_name` VARCHAR(100) NOT NULL,
    `dob` DATE NOT NULL,
    `sex` ENUM('Male', 'Female') NOT NULL,
    `religion` VARCHAR(50),
    `address` TEXT,
    `phone` VARCHAR(15) NOT NULL UNIQUE,
    -- Origin
    `region_origin` VARCHAR(50),
    `division_origin` VARCHAR(50),
    -- Family
    `guardian_name` VARCHAR(100),
    `guardian_phone` VARCHAR(15),
    `guardian_nationality` VARCHAR(50),
    -- Academic
    `faculty` VARCHAR(100),
    `department` VARCHAR(100),
    `program_type` ENUM('HND', 'Degree', 'Master') NOT NULL,
    -- Marketing
    `referral_source` VARCHAR(50),
    -- System
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Payments Table (Asynchronous Verification)
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `receipt_image` VARCHAR(255) NOT NULL, -- Path to uploaded file
    `status` ENUM('pending', 'verified', 'rejected') DEFAULT 'pending',
    `admin_note` TEXT, -- Reason for rejection or other notes
    `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `verified_at` DATETIME,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

-- Applications / Progress Tracking Table
CREATE TABLE IF NOT EXISTS `applications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `student_id` INT NOT NULL UNIQUE,
    `bio_data_complete` BOOLEAN DEFAULT 0,
    `docs_uploaded` BOOLEAN DEFAULT 0,
    `payment_verified` BOOLEAN DEFAULT 0,
    `progress_percent` INT DEFAULT 0, -- 0, 20, 60, 100
    `status` ENUM('draft', 'submitted', 'registered') DEFAULT 'draft',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

-- Insert a default admin for testing (Password: admin123)
-- In production, passwords must be hashed using password_hash()
INSERT INTO `users` (`username`, `password`, `role`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
