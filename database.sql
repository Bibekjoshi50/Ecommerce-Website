CREATE DATABASE IF NOT EXISTS trends_shop
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE trends_shop;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255),
    category VARCHAR(100),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, image, category, description) VALUES
('Cotton Trending Shirt', 19.99, 'srt1.webp', 'Men', 'Comfortable cotton shirt.'),
('Striped Trending Shirt', 22.99, 'srt2.webp', 'Men', 'Stylish striped shirt.'),
('Casual Trending Shirt', 24.99, 'srt6.webp', 'Men', 'Casual everyday shirt.');
