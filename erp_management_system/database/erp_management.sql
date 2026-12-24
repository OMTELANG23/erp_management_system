CREATE DATABASE IF NOT EXISTS erp_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE erp_management;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, role VARCHAR(40) NOT NULL DEFAULT 'Admin',
 status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE employees (
 id INT AUTO_INCREMENT PRIMARY KEY, employee_code VARCHAR(40) NOT NULL UNIQUE, full_name VARCHAR(150) NOT NULL,
 email VARCHAR(150), phone VARCHAR(40), department VARCHAR(100), job_title VARCHAR(100), joining_date DATE,
 status VARCHAR(30) DEFAULT 'Active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE customers (
 id INT AUTO_INCREMENT PRIMARY KEY, customer_name VARCHAR(150) NOT NULL, email VARCHAR(150), phone VARCHAR(40),
 address TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE suppliers (
 id INT AUTO_INCREMENT PRIMARY KEY, supplier_name VARCHAR(150) NOT NULL, email VARCHAR(150), phone VARCHAR(40),
 address TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY, sku VARCHAR(60) NOT NULL UNIQUE, product_name VARCHAR(150) NOT NULL,
 category VARCHAR(100), unit_price DECIMAL(12,2) DEFAULT 0, stock_quantity INT DEFAULT 0,
 reorder_level INT DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE sales (
 id INT AUTO_INCREMENT PRIMARY KEY, order_number VARCHAR(60) NOT NULL UNIQUE, customer_name VARCHAR(150) NOT NULL,
 order_date DATE NOT NULL, total_amount DECIMAL(12,2) DEFAULT 0, status VARCHAR(30) DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE purchases (
 id INT AUTO_INCREMENT PRIMARY KEY, order_number VARCHAR(60) NOT NULL UNIQUE, supplier_name VARCHAR(150) NOT NULL,
 order_date DATE NOT NULL, total_amount DECIMAL(12,2) DEFAULT 0, status VARCHAR(30) DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE expenses (
 id INT AUTO_INCREMENT PRIMARY KEY, expense_date DATE NOT NULL, category VARCHAR(100) NOT NULL,
 description TEXT, amount DECIMAL(12,2) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Demo account: admin / password. Change it immediately after first login.
INSERT INTO users (name, username, password_hash, role)
VALUES ('System Administrator','admin',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin');
