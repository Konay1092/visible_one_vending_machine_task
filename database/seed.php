<?php

//  use App\Core\Database;

use App\Core\Database;

require_once __DIR__ . '/../app/Core/Database.php';

$db = Database::connect();

/*
|--------------------------------------------------------------------------
| USERS
|--------------------------------------------------------------------------
*/

$users = [
    [
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => 'password123',
        'role' => 'ADMIN'
    ],
    [
        'name' => 'User',
        'email' => 'user@gmail.com',
        'password' => 'password123',
        'role' => 'USER'
    ]
];

$stmt = $db->prepare("
    INSERT INTO users (name, email, password_hash, role)
    VALUES (?, ?, ?, ?)
");

foreach ($users as $user) {
    $stmt->execute([
        $user['name'],
        $user['email'],
        password_hash($user['password'], PASSWORD_DEFAULT),
        $user['role']
    ]);
}
/*
|--------------------------------------------------------------------------
| PRODUCTS
|--------------------------------------------------------------------------
*/

$stmt = $db->prepare(
    "INSERT INTO products (name, price, quantity_available)
     VALUES (?, ?, ?)"
);

$products = [
    ['Coke', 3.99, 50],
    ['Pepsi', 6.885, 50],
    ['Water', 0.50, 100],
];

foreach ($products as $product) {
    $stmt->execute($product);
}

echo "Seeding completed\n";
