<?php
namespace App\Core;

use App\Controllers\ProductsController;
use App\Controllers\AuthController;
use App\Controllers\APIController;
use App\Controllers\SwaggerController;
use App\Models\ProductRepository;
use App\Models\UserRepository;
use App\Models\TransactionRepository;

class Router {
    public static function run() {
        session_start();

        $db = Database::connect();
        $productRepo = new ProductRepository($db);
        $userRepo = new UserRepository($db);
        $transactionRepo = new TransactionRepository($db);

        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        $method = $_SERVER['REQUEST_METHOD'];

        // Swagger Routes
        if ($uri === '/swagger') {
            SwaggerController::ui();
            return;
        }

        if ($uri === '/swagger-spec.json') {
            SwaggerController::generateSpec();
            return;
        }

        // API Routes
        if (strpos($uri, '/api/') === 0) {
            $apiCtrl = new APIController($productRepo, $userRepo, $transactionRepo);
            $apiCtrl->handleRequest();
            return;
        }

        // Authentication Routes
        if ($uri === '/login' && $method === 'GET') {
            $authCtrl = new AuthController($userRepo);
            $authCtrl->loginPage();
            return;
        }

        if ($uri === '/login' && $method === 'POST') {
            $authCtrl = new AuthController($userRepo);
            $authCtrl->login();
            return;
        }

        if ($uri === '/register' && $method === 'GET') {
            $authCtrl = new AuthController($userRepo);
            $authCtrl->registerPage();
            return;
        }

        if ($uri === '/register' && $method === 'POST') {
            $authCtrl = new AuthController($userRepo);
            $authCtrl->register();
            return;
        }

        if ($uri === '/logout') {
            $authCtrl = new AuthController($userRepo);
            $authCtrl->logout();
            return;
        }

        // Products Routes
        $productsCtrl = new ProductsController($productRepo, $db, $transactionRepo);

        if (($uri === '/' || $uri === '/products') && $method === 'GET') {
            $productsCtrl->index();
            return;
        }

        if ($uri === '/products/create' && $method === 'GET') {
            $productsCtrl->create();
            return;
        }

        if ($uri === '/products/create' && $method === 'POST') {
            $productsCtrl->create();
            return;
        }

        if (preg_match('#^/products/(\d+)$#', $uri, $m) && $method === 'GET') {
            $productsCtrl->show((int)$m[1]);
            return;
        }

        if (preg_match('#^/products/(\d+)/edit$#', $uri, $m) && ($method === 'GET' || $method === 'POST')) {
            $productsCtrl->edit((int)$m[1]);
            return;
        }

        if (preg_match('#^/products/(\d+)/delete$#', $uri, $m) && $method === 'POST') {
            $productsCtrl->delete((int)$m[1]);
            return;
        }

        if (preg_match('#^/products/(\d+)/purchase$#', $uri, $m) && $method === 'POST') {
            $productsCtrl->purchase((int)$m[1]);
            return;
        }

        // 404 Not Found
        http_response_code(404);
        echo "Route not found";
    }
}

