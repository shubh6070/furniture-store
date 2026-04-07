-- ===============================
-- DATABASE: furniture_db
-- ===============================

/*CREATE DATABASE IF NOT EXISTS furniture_db;
USE furniture_db;*/

-- ================= USERS =================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE users ADD mobile VARCHAR(15);
ALTER TABLE users 
ADD village VARCHAR(100),
ADD city VARCHAR(100),
ADD pincode VARCHAR(10);

-- ================= CATEGORIES =================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

INSERT INTO categories (name) VALUES
('sofa'),
('bed'),
('chair'),
('dining');

-- ================= PRODUCTS =================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price DECIMAL(10,2),
    description TEXT,
    category VARCHAR(100),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SAMPLE PRODUCTS
INSERT INTO products (name, price, description, category, image) VALUES
('Modern Sofa', 15000, 'Comfortable modern sofa', 'sofa', 'sofa.jpg'),
('Luxury Bed', 20000, 'Stylish wooden bed', 'bed', 'bed.jpg'),
('Office Chair', 5000, 'Ergonomic chair', 'chair', 'chair.jpg'),
('Dining Table Set', 18000, '4 Seater Dining Table', 'dining', 'dining.jpg');

-- ================= CART =================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1
);

-- ================= ORDERS =================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


ALTER TABLE orders 
ADD product_id INT,
ADD quantity INT;

ALTER TABLE orders 
ADD name VARCHAR(100),
ADD mobile VARCHAR(15),
ADD village VARCHAR(100),
ADD city VARCHAR(100),
ADD pincode VARCHAR(10);

-- ================= ORDER ITEMS =================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2)
);

-- ================= CUSTOM ORDERS =================
CREATE TABLE IF NOT EXISTS custom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(20),
    furniture_type VARCHAR(100),
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= CONTACT =================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE contact_messages ADD phone VARCHAR(20);
-- ================= WISHLIST =================
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT
);


CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    user_name VARCHAR(100),
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= Admin =================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    password VARCHAR(255)
);

INSERT INTO admin (username, password)
VALUES ('shubham', '@123');