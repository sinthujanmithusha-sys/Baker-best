<?php
// Database setup script
$host = 'localhost';
$user = 'root';
$pass = 'root';

// Create connection
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS bakerbest_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db("bakerbest_db");

// SQL to create tables
$sql = "
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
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

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
";

// Execute multi query
if ($conn->multi_query($sql)) {
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "Tables created successfully!<br>";
} else {
    echo "Error creating tables: " . $conn->error . "<br>";
}

// Insert default admin user (password: admin123)
$admin_sql = "INSERT IGNORE INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bakerbest.com')";

if ($conn->query($admin_sql) === TRUE) {
    echo "Admin user created successfully!<br>";
} else {
    echo "Error creating admin user: " . $conn->error . "<br>";
}

// Insert sample products
$products_sql = "INSERT IGNORE INTO products (name, description, price, category, image) VALUES 
('Sourdough Loaf', 'Traditional slow-fermented sourdough with crisp crust and soft interior', 6.50, 'bread', 'Bakedbread.jpg'),
('Croissant', 'Buttery, flaky French croissant', 3.50, 'pastries', 'Croissant.jpg'),
('Chocolate Fudge Cake', 'Rich chocolate cake with ganache frosting (serves 8-10)', 35.00, 'cakes', 'cupcake.jpg'),
('Whole Wheat Multigrain', 'Hearty bread packed with grains and seeds', 7.00, 'bread', 'Bakedbread.jpg')";

if ($conn->query($products_sql) === TRUE) {
    echo "Sample products inserted successfully!<br>";
} else {
    echo "Error inserting products: " . $conn->error . "<br>";
}

echo "<h3 style='color: green;'>Setup completed successfully! 🎉</h3>";
echo "<p><a href='index.php' style='color: blue;'>Go to Website</a></p>";
echo "<p><strong>Admin Login Details:</strong><br>";
echo "Username: <strong>admin</strong><br>";
echo "Password: <strong>admin123</strong></p>";
echo "<p><a href='admin/login.php' style='color: blue;'>Go to Admin Panel</a></p>";

$conn->close();
?>