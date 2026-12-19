CREATE DATABASE IF NOT EXISTS shopease_db;

USE shopease_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255)
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL
);

INSERT INTO products (name, category, price, description, image)
VALUES
('Headphones', 'electronics', 999, 'Good quality headphones.', 'headphones2.jpg'),
('Smart Watch', 'electronics', 1499, 'Simple smart watch.', 'smart watch2.png'),
('Bluetooth Speaker', 'electronics', 799, 'Small wireless speaker.', 'Bluetooth speaker.png'),
('Keyboard', 'electronics', 599, 'Simple computer keyboard.', 'Keyboard.png'),
('T-Shirt', 'clothing', 499, 'Comfortable cotton T-shirt.', 'T-Shirt.webp'),
('Shoes', 'clothing', 1999, 'Comfortable casual shoes.', 'Shoes2.png'),
('Backpack', 'accessories', 799, 'Useful bag for daily use.', 'backpack2.png'),
('Wallet', 'accessories', 399, 'Simple leather wallet.', 'Wallet.png');