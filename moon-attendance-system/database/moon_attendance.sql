-- Moon Attendance Management System SQL Database Setup
CREATE DATABASE IF NOT EXISTS `moon_attendance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `moon_attendance`;

-- 1. Departments Table
CREATE TABLE IF NOT EXISTS `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Classes Table
CREATE TABLE IF NOT EXISTS `classes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_name` VARCHAR(100) NOT NULL,
  `department_id` INT DEFAULT NULL,
  `section` VARCHAR(50) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'teacher', 'student') NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `profile_photo` VARCHAR(255) DEFAULT NULL,
  `reset_token` VARCHAR(255) DEFAULT NULL,
  `reset_expires` DATETIME DEFAULT NULL,
  `status` TINYINT(1) DEFAULT 1, -- 1 = Active, 0 = Inactive
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Teachers Table
CREATE TABLE IF NOT EXISTS `teachers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNIQUE NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `department_id` INT DEFAULT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Students Table
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNIQUE NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `registration_number` VARCHAR(100) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `class_id` INT DEFAULT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Subjects Table
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `subject_name` VARCHAR(100) NOT NULL,
  `subject_code` VARCHAR(50) NOT NULL UNIQUE,
  `department_id` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Teacher-Subjects Assignment Table
CREATE TABLE IF NOT EXISTS `teacher_subjects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `teacher_id` INT NOT NULL,
  `subject_id` INT NOT NULL,
  `class_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `teacher_subj_class` (`teacher_id`, `subject_id`, `class_id`),
  FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Attendance Table
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `class_id` INT NOT NULL,
  `subject_id` INT NOT NULL,
  `teacher_id` INT NOT NULL,
  `attendance_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `class_subj_date` (`class_id`, `subject_id`, `attendance_date`),
  FOREIGN KEY (`class_id`) REFERENCES `classes`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`subject_id`) REFERENCES `subjects`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`teacher_id`) REFERENCES `teachers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. Attendance Details Table
CREATE TABLE IF NOT EXISTS `attendance_details` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `attendance_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `status` ENUM('Present', 'Absent', 'Late', 'Excused') NOT NULL,
  `remarks` VARCHAR(255) DEFAULT NULL,
  UNIQUE KEY `attendance_student` (`attendance_id`, `student_id`),
  FOREIGN KEY (`attendance_id`) REFERENCES `attendance`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. Saved Reports Table
CREATE TABLE IF NOT EXISTS `reports` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `report_type` ENUM('daily', 'weekly', 'monthly', 'student', 'teacher', 'class') NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `generated_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`generated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. Audit Logs Table
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `action` VARCHAR(255) NOT NULL,
  `details` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ==========================================
-- SEED DATA
-- ==========================================

-- Seed Departments
INSERT INTO `departments` (`id`, `name`, `description`) VALUES
(1, 'Computer Science & Engineering', 'Department of Software Engineering, Networks, and AI'),
(2, 'Information Technology', 'Department of Database Systems, Web, and Cloud Computing'),
(3, 'Business Administration', 'Department of Management, Marketing, and Accounting');

-- Seed Classes
INSERT INTO `classes` (`id`, `class_name`, `department_id`, `section`) VALUES
(1, 'CSE-2026', 1, 'Section A'),
(2, 'IT-2026', 2, 'Section B'),
(3, 'BBA-2027', 3, 'Section A');

-- Seed Subjects
INSERT INTO `subjects` (`id`, `subject_name`, `subject_code`, `department_id`) VALUES
(1, 'Web Programming with PHP', 'CSE-401', 1),
(2, 'Database Management Systems', 'IT-302', 2),
(3, 'Artificial Intelligence', 'CSE-410', 1),
(4, 'Principles of Management', 'BBA-101', 3);

-- Seed Users (Bcrypt Passwords: Admin@123, Teacher@123, Student@123)
-- Admin
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`, `status`) VALUES
(1, 'admin', '$2y$10$umOX9hIjKXnmwVgYvijFQ.uT3NR6qL/MCOcbGoqks6S1Onah3NK9y', 'admin', 'admin@moon.edu', 1);

-- Teachers (User IDs 2, 3)
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`, `status`) VALUES
(2, 'teacher1', '$2y$10$F.aD0YwMBtGm4dDg5fA4j.e51.emJNq0d/HLWCBC4pnUkXLyd1CXK', 'teacher', 'teacher1@moon.edu', 1),
(3, 'teacher2', '$2y$10$F.aD0YwMBtGm4dDg5fA4j.e51.emJNq0d/HLWCBC4pnUkXLyd1CXK', 'teacher', 'teacher2@moon.edu', 1);

-- Students (User IDs 4, 5, 6, 7, 8, 9)
INSERT INTO `users` (`id`, `username`, `password`, `role`, `email`, `status`) VALUES
(4, 'student1', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student1@moon.edu', 1),
(5, 'student2', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student2@moon.edu', 1),
(6, 'student3', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student3@moon.edu', 1),
(7, 'student4', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student4@moon.edu', 1),
(8, 'student5', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student5@moon.edu', 1),
(9, 'student6', '$2y$10$tsvtUiw40IgmKqCvTcmf/enspBhAxMXh.NQIJ2LcY7IhZlW194gc6', 'student', 'student6@moon.edu', 1);

-- Seed Teachers Records
INSERT INTO `teachers` (`id`, `user_id`, `name`, `email`, `phone`, `department_id`, `status`) VALUES
(1, 2, 'Dr. Sarah Connor', 'teacher1@moon.edu', '555-0199', 1, 'active'),
(2, 3, 'Prof. Alan Turing', 'teacher2@moon.edu', '555-0120', 2, 'active');

-- Seed Students Records
INSERT INTO `students` (`id`, `user_id`, `name`, `registration_number`, `email`, `phone`, `class_id`, `status`) VALUES
(1, 4, 'Alice Smith', 'REG-1001', 'student1@moon.edu', '555-0101', 1, 'active'),
(2, 5, 'Bob Jones', 'REG-1002', 'student2@moon.edu', '555-0102', 1, 'active'),
(3, 6, 'Charlie Brown', 'REG-1003', 'student3@moon.edu', '555-0103', 1, 'active'),
(4, 7, 'Diana Prince', 'REG-1004', 'student4@moon.edu', '555-0104', 2, 'active'),
(5, 8, 'Evan Wright', 'REG-1005', 'student5@moon.edu', '555-0105', 2, 'active'),
(6, 9, 'Fiona Gallagher', 'REG-1006', 'student6@moon.edu', '555-0106', 3, 'active');

-- Seed Teacher Subject Assignments
INSERT INTO `teacher_subjects` (`id`, `teacher_id`, `subject_id`, `class_id`) VALUES
(1, 1, 1, 1), -- Dr. Sarah Connor teaches PHP to CSE-2026
(2, 1, 3, 1), -- Dr. Sarah Connor teaches AI to CSE-2026
(3, 2, 2, 2); -- Prof. Alan Turing teaches DBMS to IT-2026

-- Seed Attendance & Details (Some historic records for reports)
-- We will seed attendance for CSE-2026, PHP class, for the last few days
INSERT INTO `attendance` (`id`, `class_id`, `subject_id`, `teacher_id`, `attendance_date`) VALUES
(1, 1, 1, 1, '2026-07-08'),
(2, 1, 1, 1, '2026-07-09'),
(3, 1, 1, 1, '2026-07-10');

-- Details for '2026-07-08'
INSERT INTO `attendance_details` (`attendance_id`, `student_id`, `status`, `remarks`) VALUES
(1, 1, 'Present', 'Arrived on time'),
(1, 2, 'Present', ''),
(1, 3, 'Absent', 'No notification');

-- Details for '2026-07-09'
INSERT INTO `attendance_details` (`attendance_id`, `student_id`, `status`, `remarks`) VALUES
(2, 1, 'Present', ''),
(2, 2, 'Late', 'Bus was delayed'),
(2, 3, 'Present', '');

-- Details for '2026-07-10'
INSERT INTO `attendance_details` (`attendance_id`, `student_id`, `status`, `remarks`) VALUES
(3, 1, 'Present', ''),
(3, 2, 'Present', ''),
(3, 3, 'Excused', 'Sick leave');

-- Seed Audit Log
INSERT INTO `audit_logs` (`user_id`, `action`, `details`) VALUES
(1, 'SYSTEM_INIT', 'Database initialized and seeded with default data.');
