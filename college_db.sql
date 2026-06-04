-- College Result Management System Database
-- Created for PHP MySQL Project

-- Create Database
CREATE DATABASE IF NOT EXISTS college_db;
USE college_db;

-- Admin Table
CREATE TABLE admin (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (username: admin, password: admin123)
INSERT INTO admin (username, password, email) VALUES 
('admin', 'admin123', 'admin@college.edu');

-- Students Table
CREATE TABLE students (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    roll_number VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    branch VARCHAR(50) NOT NULL,
    semester INT(2) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(15),
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Subjects Table
CREATE TABLE subjects (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL,
    branch VARCHAR(50) NOT NULL,
    semester INT(2) NOT NULL,
    max_marks INT(3) DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Results Table
CREATE TABLE results (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    student_id INT(11) NOT NULL,
    subject_id INT(11) NOT NULL,
    marks_obtained INT(3) NOT NULL,
    grade VARCHAR(2) NOT NULL,
    status ENUM('Pass', 'Fail') NOT NULL,
    exam_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_subject (student_id, subject_id)
);

-- Sample Data for Testing

-- Insert Sample Students
INSERT INTO students (roll_number, name, father_name, branch, semester, email, phone) VALUES
('2021001', 'Rahul Kumar', 'Shyam Kumar', 'Computer Science', 4, 'rahul@email.com', '9876543210'),
('2021002', 'Priya Sharma', 'Rajesh Sharma', 'Computer Science', 4, 'priya@email.com', '9876543211'),
('2021003', 'Amit Singh', 'Suresh Singh', 'Information Technology', 4, 'amit@email.com', '9876543212'),
('2021004', 'Neha Patel', 'Ramesh Patel', 'Computer Science', 4, 'neha@email.com', '9876543213'),
('2021005', 'Vikram Reddy', 'Venkat Reddy', 'Information Technology', 4, 'vikram@email.com', '9876543214');

-- Insert Sample Subjects
INSERT INTO subjects (subject_name, subject_code, branch, semester, max_marks) VALUES
('Data Structures', 'CS201', 'Computer Science', 4, 100),
('Database Management', 'CS202', 'Computer Science', 4, 100),
('Web Development', 'CS203', 'Computer Science', 4, 100),
('Software Engineering', 'CS204', 'Computer Science', 4, 100),
('Data Structures', 'IT201', 'Information Technology', 4, 100),
('Database Management', 'IT202', 'Information Technology', 4, 100),
('Web Development', 'IT203', 'Information Technology', 4, 100),
('Network Security', 'IT204', 'Information Technology', 4, 100);

-- Insert Sample Results
INSERT INTO results (student_id, subject_id, marks_obtained, grade, status, exam_date) VALUES
(1, 1, 85, 'A', 'Pass', '2024-01-15'),
(1, 2, 78, 'B', 'Pass', '2024-01-16'),
(1, 3, 92, 'A+', 'Pass', '2024-01-17'),
(1, 4, 71, 'B', 'Pass', '2024-01-18'),
(2, 1, 65, 'C', 'Pass', '2024-01-15'),
(2, 2, 88, 'A', 'Pass', '2024-01-16'),
(2, 3, 45, 'F', 'Fail', '2024-01-17'),
(2, 4, 73, 'B', 'Pass', '2024-01-18'),
(3, 5, 82, 'A', 'Pass', '2024-01-15'),
(3, 6, 76, 'B', 'Pass', '2024-01-16'),
(3, 7, 91, 'A+', 'Pass', '2024-01-17'),
(3, 8, 68, 'B', 'Pass', '2024-01-18');
