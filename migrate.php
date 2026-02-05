<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password

// 1. Connect without database selected to create it
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Create Database
$sqlDB = "CREATE DATABASE IF NOT EXISTS umkm_aksesoris";
if ($conn->query($sqlDB) === TRUE) {
    echo "Database created/checked successfully\n";
} else {
    echo "Error creating database: " . $conn->error . "\n";
}

// 3. Select Database
$conn->select_db('umkm_aksesoris');

// 4. Create Tables

// Users Table
$sqlUsers = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sqlUsers) === TRUE) {
    echo "Users table updated/created successfully\n";
} else {
    echo "Error updating Users table: " . $conn->error . "\n";
}

// Produk Table (Missing in original migrate.php)
$sqlProduk = "CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255)
)";

if ($conn->query($sqlProduk) === TRUE) {
    echo "Produk table updated/created successfully\n";
} else {
    echo "Error updating Produk table: " . $conn->error . "\n";
}

// Orders Table
$sqlOrders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'selesai', 'dibatalkan') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES produk(id)
)";

if ($conn->query($sqlOrders) === TRUE) {
    echo "Orders table updated/created successfully\n";
} else {
    echo "Error updating Orders table: " . $conn->error . "\n";
}

// 5. Insert Admin User if not exists (Optional but good for testing)
$adminEmail = 'admin@example.com'; 
$checkAdmin = $conn->query("SELECT * FROM users WHERE email = '$adminEmail'");
if ($checkAdmin->num_rows == 0) {
    // Note: This is a regular user in the 'users' table. 
    // The admin/login.php seems to use hardcoded credentials currently.
    // So this is just a dummy user for now if we needed DB based admin later.
}

$conn->close();
?>
