<?php
use App\Core\Database;

require_once __DIR__ . '/../app/Core/Database.php';
$db = Database::connect();

$db->exec("SET FOREIGN_KEY_CHECKS = 0");

$db->exec("DROP TABLE IF EXISTS transactions");
$db->exec("DROP TABLE IF EXISTS products");
$db->exec("DROP TABLE IF EXISTS users");

$db->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "Database reset completed\n";
