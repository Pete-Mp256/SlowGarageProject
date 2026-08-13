-- ============================================
-- Garage Service Booking System - Database Schema
-- Import this file in phpMyAdmin, or run:
--   mysql -u root -p < garage_db.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS garage_db;
USE garage_db;

-- ---------- Users ----------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- Appointments ----------
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_make VARCHAR(50) NOT NULL,
    car_model VARCHAR(50) NOT NULL,
    plate_number VARCHAR(20) NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'Confirmed', 'In Progress', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Optional: a demo account (password is "password123") ----------
-- INSERT INTO users (full_name, email, phone, password)
-- VALUES ('Demo User', 'demo@garage.com', '0700000000', '$2y$10$examplehashreplaceafterregistering');
