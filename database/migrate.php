<?php

use App\Core\Database;

require_once __DIR__ . '/../app/Core/Database.php';

$db = Database::connect();

$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(150) UNIQUE,
        password_hash VARCHAR(255),
        role ENUM('ADMIN','USER') DEFAULT 'USER'
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        price DECIMAL(10,3),
        quantity_available INT
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT,
        quantity INT,
        total_price DECIMAL(10,3),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

echo "Migration completed\n";
