-- CampusFix Database Schema
-- Stores users, campus locations, maintenance issues, and status updates

CREATE DATABASE IF NOT EXISTS campusfix;
USE campusfix;

-- 1. Users Table (Students, Staff, Technicians, Admins)
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'staff', 'technician', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Campus Locations Table
CREATE TABLE IF NOT EXISTS locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    building_name VARCHAR(100) NOT NULL,
    floor_number VARCHAR(20),
    room_or_area VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Maintenance Issues Table
CREATE TABLE IF NOT EXISTS issues (
    issue_id INT AUTO_INCREMENT PRIMARY KEY,
    reported_by INT NOT NULL,
    assigned_to INT NULL,
    location_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    category ENUM('electrical', 'plumbing', 'furniture', 'it_network', 'sanitation', 'other') DEFAULT 'other',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('pending', 'in_progress', 'resolved', 'closed') DEFAULT 'pending',
    description TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reported_by) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (location_id) REFERENCES locations(location_id) ON DELETE RESTRICT
);

-- 4. Issue Activity / Status Logs Table
CREATE TABLE IF NOT EXISTS issue_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    issue_id INT NOT NULL,
    updated_by INT NOT NULL,
    old_status VARCHAR(30),
    new_status VARCHAR(30) NOT NULL,
    comment TEXT,
    logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (issue_id) REFERENCES issues(issue_id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Sample Seed Data for Testing
INSERT INTO locations (building_name, floor_number, room_or_area) VALUES
('Main Library', '2nd Floor', 'Reading Hall B'),
('Science Block', 'Ground Floor', 'Computer Lab 1'),
('Hostel Block A', '1st Floor', 'Corridor Washroom');
