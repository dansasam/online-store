-- Online Store Database Setup

CREATE DATABASE IF NOT EXISTS online_store;
USE online_store;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 100,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status VARCHAR(50) DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_reference VARCHAR(255),
    checkout_session_id VARCHAR(255),
    customer_email VARCHAR(255),
    customer_phone VARCHAR(20),
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Payment Transactions Table (for tracking PayMongo transactions)
CREATE TABLE IF NOT EXISTS payment_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    payment_id VARCHAR(255) UNIQUE,
    amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10),
    status VARCHAR(50) DEFAULT 'pending',
    payment_method VARCHAR(50),
    source_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Webhooks Log Table (for tracking PayMongo webhooks)
CREATE TABLE IF NOT EXISTS webhook_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_type VARCHAR(100),
    event_data JSON,
    processed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Demo User
INSERT INTO users (email, password, first_name, last_name, phone, address) VALUES
('demo@example.com', '$2y$10$u5GUfwT1.KmV8j8p5WQS6OdYeNqfH9FzQ0CvqvJ8i8ZZ8ZZ8Z8ZZu', 'Demo', 'User', '09123456789', '123 Main St, Manila');

-- Sample Products
INSERT INTO products (name, description, price, image_url) VALUES
('Wireless Headphones', 'High-quality wireless headphones with noise cancellation. Premium sound quality and 30-hour battery life.', 2999.00, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop'),
('USB-C Charging Cable', 'Durable USB-C to USB-C charging cable. Fast charging support up to 100W. 2 meter length.', 499.00, 'https://images.unsplash.com/photo-1625948872050-f3141d4e28e9?w=400&h=400&fit=crop'),
('Phone Screen Protector', 'Tempered glass screen protector. 9H hardness rating. Easy to apply with alignment tool included.', 399.00, 'https://images.unsplash.com/photo-1511707267537-b85faf00021e?w=400&h=400&fit=crop'),
('Laptop Stand', 'Adjustable aluminum laptop stand. Ergonomic design for better posture. Supports up to 15kg.', 1999.00, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400&h=400&fit=crop'),
('Wireless Mouse', 'Ergonomic wireless mouse with precision tracking. 2.4GHz USB receiver. 12-month battery life.', 899.00, 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=400&h=400&fit=crop'),
('USB Flash Drive 256GB', 'High-speed USB 3.0 flash drive with 256GB storage. Read speed up to 400MB/s.', 1299.00, 'https://images.unsplash.com/photo-1597872200969-2b65d56bd16b?w=400&h=400&fit=crop'),
('Mechanical Keyboard', 'RGB mechanical keyboard with Cherry MX switches. Programmable keys. German-engineered quality.', 3499.00, 'https://images.unsplash.com/photo-1587829191301-dc798b83add3?w=400&h=400&fit=crop'),
('Webcam 4K', 'Ultra HD 4K webcam with autofocus. Wide 90-degree field of view. Perfect for streaming and video calls.', 1899.00, 'https://images.unsplash.com/photo-1598296170515-5da12ac0ecb9?w=400&h=400&fit=crop'),
('Phone Case', 'Shockproof phone case with premium materials. Anti-slip grip. Available for multiple phone models.', 599.00, 'https://images.unsplash.com/photo-1635945066583-d8fb9b05c23f?w=400&h=400&fit=crop'),
('Portable Speaker', 'Bluetooth portable speaker with 360-degree sound. Waterproof design. 20-hour battery life.', 1599.00, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=400&fit=crop');
