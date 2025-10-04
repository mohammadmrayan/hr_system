CREATE DATABASE IF NOT EXISTS hr_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hr_system;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS departments (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE);
CREATE TABLE IF NOT EXISTS employees (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE, phone VARCHAR(50), department_id INT NULL, salary DECIMAL(10,2) DEFAULT 0, FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS attendance (id INT AUTO_INCREMENT PRIMARY KEY, employee_id INT NOT NULL, date DATE NOT NULL, status ENUM('Present','Absent') NOT NULL DEFAULT 'Present', UNIQUE KEY unique_attendance (employee_id, date), FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS leaves (id INT AUTO_INCREMENT PRIMARY KEY, employee_id INT NOT NULL, from_date DATE NOT NULL, to_date DATE NOT NULL, reason TEXT, status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending', FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE);
INSERT INTO users (name, email, password_hash) VALUES ('Admin', 'admin@example.com', '$2y$10$M4b9n9q8X9V7fC2F1z7zvOQv8V9D3yXyQ3Vd3d0w3GvP3y7h6H1Ze') ON DUPLICATE KEY UPDATE email=email;
INSERT IGNORE INTO departments (id, name) VALUES (1, 'HR'), (2, 'Engineering'), (3, 'Sales');
