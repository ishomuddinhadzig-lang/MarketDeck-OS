-- Database: db_marketdeck
CREATE DATABASE IF NOT EXISTS db_marketdeck;
USE db_marketdeck;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Shops
CREATE TABLE shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    url_link TEXT NOT NULL,
    icon_image VARCHAR(255) DEFAULT 'default-shop.png',
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Activity Logs
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    shop_id INT NOT NULL,
    clicked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO users (email, username, password, role) VALUES 
('admin@marketdeck.com', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password

-- Insert Default Shops
INSERT INTO shops (user_id, name, url_link, icon_image, status) VALUES
(NULL, 'Shopee', 'https://shopee.co.id', 'shopee.png', 'approved'),
(NULL, 'Tokopedia', 'https://www.tokopedia.com', 'tokopedia.png', 'approved'),
(NULL, 'Lazada', 'https://www.lazada.co.id', 'lazada.png', 'approved'),
(NULL, 'Bukalapak', 'https://www.bukalapak.com', 'bukalapak.png', 'approved'),
(NULL, 'Blibli', 'https://www.blibli.com', 'blibli.png', 'approved');