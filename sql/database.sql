CREATE DATABASE IF NOT EXISTS bakerbest_db;
USE bakerbest_db;

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    order_details TEXT NOT NULL,
    total_amount DECIMAL(10,2),
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    delivery_date DATE,
    special_requests TEXT,
    delivery_option ENUM('pickup', 'delivery') DEFAULT 'pickup',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contacts table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin users table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bakerbest.com');

-- Insert sample products
INSERT INTO products (name, description, price, category, image) VALUES 
('Sourdough Loaf', 'Traditional slow-fermented sourdough with crisp crust and soft interior', 6.50, 'bread', 'sourdough.jpg'),
('Croissant', 'Buttery, flaky French croissant', 3.50, 'pastries', 'croissant.jpg'),
('Chocolate Fudge Cake', 'Rich chocolate cake with ganache frosting (serves 8-10)', 35.00, 'cakes', 'chocolate-cake.jpg'),
('Whole Wheat Multigrain', 'Hearty bread packed with grains and seeds', 7.00, 'bread', 'multigrain.jpg');