CREATE DATABASE IF NOT EXISTS canzivo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE canzivo_db;

-- 1. Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'staff', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Menu catalog
CREATE TABLE IF NOT EXISTS menu_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    is_available TINYINT(1) DEFAULT 1
);

-- 3. Orders Master
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_number INT NOT NULL,
    total_amount DECIMAL(8,2) NOT NULL,
    status ENUM('Pending', 'In Preparation', 'Ready for Pickup', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- 4. Order Items Breakdown
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

-- Seed Initial Test Records
INSERT INTO users (user_id, name, email, password_hash, role) VALUES 
(1, 'Rahul Nair', 'rahul@campus.edu', 'hash123', 'student'),
(2, 'Aparna Das', 'aparna@campus.edu', 'hash123', 'student'),
(3, 'Staff Kitchen', 'staff@canzivo.com', 'hash123', 'staff')
ON DUPLICATE KEY UPDATE user_id=user_id;

INSERT INTO menu_items (item_id, name, category, price, is_available) VALUES 
(1, 'Chicken Biryani', 'Meals', 140.00, 1),
(2, 'Egg Puffs', 'Snacks', 20.00, 1),
(3, 'Masala Dosa', 'Meals', 50.00, 1),
(4, 'Cold Coffee', 'Beverages', 45.00, 1)
ON DUPLICATE KEY UPDATE item_id=item_id;

-- Seed Active Demo Orders
INSERT INTO orders (order_id, user_id, token_number, total_amount, status, created_at) VALUES 
(101, 1, 401, 160.00, 'Pending', NOW() - INTERVAL 12 MINUTE),
(102, 2, 402, 50.00, 'In Preparation', NOW() - INTERVAL 6 MINUTE),
(103, 1, 403, 45.00, 'Ready for Pickup', NOW() - INTERVAL 2 MINUTE)
ON DUPLICATE KEY UPDATE order_id=order_id;

INSERT INTO order_items (order_id, item_id, quantity, subtotal) VALUES 
(101, 1, 1, 140.00),
(101, 2, 1, 20.00),
(102, 3, 1, 50.00),
(103, 4, 1, 45.00)
ON DUPLICATE KEY UPDATE order_item_id=order_item_id;

