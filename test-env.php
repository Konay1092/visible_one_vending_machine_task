<?php
require 'vendor/autoload.php';

use App\Core\Config;
use App\Core\Database;

// Test Config class
Config::load();
echo "=== Configuration Loaded ===\n";
echo "DB Host: " . Config::dbHost() . "\n";
echo "DB Name: " . Config::dbName() . "\n";
echo "DB User: " . Config::dbUser() . "\n";
echo "JWT Algorithm: " . Config::jwtAlgorithm() . "\n";
echo "JWT Expiry: " . Config::jwtExpiry() . " seconds\n";
echo "APP Env: " . Config::appEnv() . "\n";
echo "API Base URL: " . Config::apiBaseUrl() . "\n";
echo "\n=== Testing Database Connection ===\n";

try {
    $db = Database::connect();
    echo "✓ Database connected successfully!\n";
    
    // Test a query
    $result = $db->query("SELECT COUNT(*) as count FROM products")->fetch();
    echo "✓ Products in database: " . $result['count'] . "\n";
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}

echo "\n=== Configuration Complete ===\n";
echo "Your project is now using .env for configuration!\n";
