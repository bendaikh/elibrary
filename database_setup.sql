-- AI-Powered E-Library Database Setup
-- Run this SQL script to create the database and user

-- Create database
CREATE DATABASE IF NOT EXISTS `elibrary` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Create user (optional - you can use root or create a dedicated user)
CREATE USER IF NOT EXISTS 'elibrary_user'@'localhost' IDENTIFIED BY 'elibrary_password';

-- Grant privileges to the user
GRANT ALL PRIVILEGES ON `elibrary`.* TO 'elibrary_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Use the database
USE `elibrary`;

-- Show tables (will be empty until migrations are run)
SHOW TABLES;
