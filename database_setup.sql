-- Database Setup for Digital Maize Record System
-- Import this SQL file into your MySQL database

-- Create Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150),
    phone_number VARCHAR(15),
    role ENUM('admin', 'user') DEFAULT 'user',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX(username),
    INDEX(email)
);

-- Create Farmers Table
CREATE TABLE IF NOT EXISTS farmers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    contact VARCHAR(15) NOT NULL,
    location VARCHAR(255) NOT NULL,
    registration_date DATE NOT NULL,
    created_by INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX(farmer_code),
    INDEX(status)
);

-- Create Deliveries Table
CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    delivery_code VARCHAR(50) UNIQUE NOT NULL,
    farmer_id INT NOT NULL,
    delivery_date DATE NOT NULL,
    weight_kg DECIMAL(10, 2) NOT NULL,
    price_per_kg DECIMAL(10, 2) NOT NULL,
    total DECIMAL(12, 2) NOT NULL,
    recorded_by INT,
    status ENUM('pending', 'confirmed', 'paid') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (farmer_id) REFERENCES farmers(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX(delivery_code),
    INDEX(farmer_id),
    INDEX(delivery_date),
    INDEX(status)
);

-- Insert Sample Admin User (Optional)
-- Username: admin, Password: 1234
INSERT IGNORE INTO users (username, email, password, full_name, phone_number, role, created_at)
VALUES ('admin', 'admin@farm.local', '1234', 'System Administrator', '0700000000', 'admin', NOW());
