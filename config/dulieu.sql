CREATE DATABASE IF NOT EXISTS ban_linh_kien CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ban_linh_kien;

-- 1. Bảng người dùng
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(15),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng danh mục linh kiện
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- 3. Bảng sản phẩm (linh kiện)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    sku VARCHAR(50) UNIQUE, -- Mã linh kiện
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    specs TEXT,             -- Thông số kỹ thuật (JSON hoặc text)
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 4. Bảng đơn hàng
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    shipping_address TEXT NOT NULL,
    total_amount DECIMAL(12, 2) NOT NULL,
    status ENUM('pending', 'shipping', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 5. Bảng chi tiết đơn hàng
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Dữ liệu mẫu
INSERT INTO categories (name) VALUES ('Vi điều khiển & Board'), ('Cảm biến'), ('Module nguồn'), ('Linh kiện thụ động');
INSERT INTO products (category_id, name, sku, price, stock, specs) VALUES
(1, 'Arduino Uno R3 DIP', 'ARD-UNO-R3', 135000, 50, 'Vi điều khiển ATmega328P, 5V, 14 chân Digital I/O'),
(1, 'ESP32 DevKit V1 30Pin', 'ESP32-30P', 110000, 40, 'WiFi + Bluetooth, Dual-core 240MHz, 3.3V'),
(2, 'Cảm biến nhiệt độ độ ẩm DHT22', 'SEN-DHT22', 65000, 100, 'Điện áp 3.3V-5V, sai số +-0.5 độ C');
