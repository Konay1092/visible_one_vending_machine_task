<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

header('Content-Type:application/json');
$db=Database::connect();
echo json_encode($db->query("SELECT * FROM products")->fetchAll());