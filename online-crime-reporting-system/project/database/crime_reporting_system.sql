-- Database: crime_reporting_system
CREATE DATABASE IF NOT EXISTS `crime_reporting_system` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `crime_reporting_system`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `first_name` VARCHAR(50) NOT NULL,
    `last_name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(15) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `address` TEXT NOT NULL,
    `city` VARCHAR(50) NOT NULL,
    `state` VARCHAR(50) NOT NULL,
    `pincode` VARCHAR(10) NOT NULL,
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `status` ENUM('active', 'inactive', 'blocked') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Crime Categories Table
CREATE TABLE IF NOT EXISTS `crime_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_name` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Complaints Table
CREATE TABLE IF NOT EXISTS `complaints` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `case_number` VARCHAR(20) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT NOT NULL,
    `incident_date` DATE NOT NULL,
    `incident_time` TIME NOT NULL,
    `location` VARCHAR(255) NOT NULL,
    `latitude` VARCHAR(50) DEFAULT NULL,
    `longitude` VARCHAR(50) DEFAULT NULL,
    `priority` ENUM('low', 'medium', 'high', 'critical') DEFAULT 'medium',
    `status` ENUM('filed', 'under_review', 'investigating', 'resolved', 'closed') DEFAULT 'filed',
    `assigned_officer` VARCHAR(100) DEFAULT 'Unassigned',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `crime_categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Complaint Updates Table
CREATE TABLE IF NOT EXISTS `complaint_updates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `complaint_id` INT NOT NULL,
    `update_text` TEXT NOT NULL,
    `updated_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`complaint_id`) REFERENCES `complaints`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Audit Logs Table
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT DEFAULT NULL,
    `action` VARCHAR(100) NOT NULL,
    `details` TEXT,
    `ip_address` VARCHAR(45),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Crime Categories
INSERT IGNORE INTO `crime_categories` (`category_name`, `description`) VALUES
('Theft', 'Theft of property, vehicles, mobile phones, or valuables'),
('Cybercrime', 'Online fraud, phishing, identity theft, or hacking'),
('Assault', 'Physical assault or violence'),
('Fraud', 'Financial or document fraud'),
('Vandalism', 'Damage to public or private property'),
('Missing Person', 'Report a missing person'),
('Domestic Violence', 'Domestic abuse or harassment'),
('Other', 'Other criminal incidents');

-- Seed Demo Admin Account (Email: admin@crime.com | Password: admin123)
INSERT IGNORE INTO `users` (`first_name`, `last_name`, `email`, `phone`, `password`, `address`, `city`, `state`, `pincode`, `role`, `status`) VALUES
('Admin', 'User', 'admin@crime.com', '9999999999', '$2b$12$PZYczHeL0u.2gAHQ4EHr3ul8MNUj11vHcZWZbRFmg15dEkteJoEiu', 'Police Headquarters, Wagholi', 'Pune', 'Maharashtra', '412207', 'admin', 'active');
