<?php

// require_once __DIR__ . '/vendor/autoload.php';

// use App\Core\Router;

// try {
//     Router::run();
// } catch (Exception $e) {
//     http_response_code(500);
//     echo "Error: " . htmlspecialchars($e->getMessage());
// }


require_once __DIR__ . '/vendor/autoload.php';

use App\Core\Router;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Serve OpenAPI spec as static JSON
if ($path === '/swagger-spec.json') {
    header('Content-Type: application/json; charset=utf-8');
    readfile(__DIR__ . '/swagger-spec.json');
    exit;
}

/**
 * =========================
 * GLOBAL CORS CONFIG
 * =========================
 */
$allowedOrigins = getenv('CORS_ALLOWED_ORIGINS') ?: '*';

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($allowedOrigins === '*' || str_contains($allowedOrigins, $origin)) {
    header("Access-Control-Allow-Origin: $origin");
}

header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Max-Age: 86400");

/**
 * =========================
 * HANDLE PREFLIGHT
 * =========================
 */
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

/**
 * =========================
 * RUN APPLICATION
 * =========================
 */
try {
    Router::run();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Server error',
        'message' => $e->getMessage()
    ]);
}
