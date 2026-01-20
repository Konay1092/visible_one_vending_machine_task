<?php
namespace App\Controllers;

use App\Core\JWTHandler;
use App\Core\Validator;
use App\Models\ProductRepository;
use App\Models\UserRepository;
use App\Models\TransactionRepository;
use App\Core\Auth;
use Exception;

/**
 * @OA\Info(
 *     title="Vending Machine API",
 *     version="1.0.0",
 *     description="PHP Vending Machine System with JWT Authentication",
 *     @OA\Contact(
 *         name="Support",
 *         email="support@vendingmachine.com"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * @OA\Server(
 *     url="http://localhost",
 *     description="Development Server"
 * )
 * @OA\SecurityScheme(
 *     name="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="JWT token obtained from login/register endpoints"
 * )
 * @OA\Schema(
 *     schema="Product",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Soda Can"),
 *     @OA\Property(property="price", type="number", format="float", example=1.50),
 *     @OA\Property(property="quantity_available", type="integer", example=100)
 * )
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string"),
 *     @OA\Property(property="email", type="string", format="email"),
 *     @OA\Property(property="role", type="string", enum={"ADMIN","USER"})
 * )
 * @OA\Tag(
 *     name="Auth",
 *     description="Authentication endpoints"
 * )
 * @OA\Tag(
 *     name="Products",
 *     description="Product management endpoints"
 * )
 * @OA\Tag(
 *     name="Transactions",
 *     description="Transaction endpoints"
 * )
 */
class APIController {
    private ProductRepository $productRepo;
    private UserRepository $userRepo;
    private TransactionRepository $transactionRepo;

    public function __construct(
        ProductRepository $productRepo,
        UserRepository $userRepo,
        TransactionRepository $transactionRepo
    ) {
        $this->productRepo = $productRepo;
        $this->userRepo = $userRepo;
        $this->transactionRepo = $transactionRepo;
    }

    /**
     * Handle API requests
     */
    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        header('Content-Type: application/json');

        try {
            // API Authentication Routes
            if ($uri === '/api/auth/login' && $method === 'POST') {
                $this->login();
                return;
            }

            if ($uri === '/api/auth/register' && $method === 'POST') {
                $this->register();
                return;
            }

            // Public Products Routes (no auth required)
            if ($uri === '/api/products' && $method === 'GET') {
                $this->getProducts();
                return;
            }

            if (preg_match('#^/api/products/(\d+)$#', $uri, $m) && $method === 'GET') {
                $this->getProduct((int)$m[1]);
                return;
            }

            // Authenticate for protected routes
            $user = $this->authenticateRequest();

            // Protected Products Routes
            if ($uri === '/api/products' && $method === 'POST') {
                $this->createProduct($user);
                return;
            }

            if (preg_match('#^/api/products/(\d+)$#', $uri, $m) && $method === 'PUT') {
                $this->updateProduct((int)$m[1], $user);
                return;
            }

            if (preg_match('#^/api/products/(\d+)$#', $uri, $m) && $method === 'DELETE') {
                $this->deleteProduct((int)$m[1], $user);
                return;
            }

            if (preg_match('#^/api/products/(\d+)/purchase$#', $uri, $m) && $method === 'POST') {
                $this->purchaseProduct((int)$m[1], $user);
                return;
            }

            // Transactions Routes
            if ($uri === '/api/transactions' && $method === 'GET') {
                $this->getTransactions($user);
                return;
            }

            if (preg_match('#^/api/transactions/(\d+)$#', $uri, $m) && $method === 'GET') {
                $this->getTransaction((int)$m[1], $user);
                return;
            }

            http_response_code(404);
            echo json_encode(['error' => 'Endpoint not found']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Authenticate API request using JWT token
     */
    private function authenticateRequest(): array {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';

        if (empty($authHeader)) {
            http_response_code(401);
            exit(json_encode(['error' => 'Missing authorization header']));
        }

        if (!preg_match('/Bearer\s+(.+)/', $authHeader, $matches)) {
            http_response_code(401);
            exit(json_encode(['error' => 'Invalid authorization header format']));
        }

        $token = $matches[1];
        $decoded = JWTHandler::verifyToken($token);

        if (!$decoded) {
            http_response_code(401);
            exit(json_encode(['error' => 'Invalid or expired token']));
        }

        return $decoded;
    }

    /**
     * Login and return JWT token
     * @OA\Post(
     *     path="/api/auth/login",
     *     summary="User login",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"email", "password"},
     *                 @OA\Property(property="email", type="string", format="email", example="user@example.com"),
     *                 @OA\Property(property="password", type="string", format="password", example="password123")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="token", type="string", example="eyJ..."),
     *             @OA\Property(property="user", type="object", ref="#/components/schemas/User")
     *         )
     *     ),
     *     @OA\Response(response=400, description="Invalid credentials")
     * )
     */
    private function login() {
        $data = json_decode(file_get_contents('php://input'), true);

        try {
            Validator::login($data);

            $user = $this->userRepo->findByEmail($data['email']);
            if (!$user || !Auth::verifyPassword($data['password'], $user['password_hash'])) {
                throw new Exception('Invalid email or password');
            }

            $token = JWTHandler::generateToken($user['id'], $user['email'], $user['role']);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Register new user and return JWT token
     * @OA\Post(
     *     path="/api/auth/register",
     *     summary="User registration",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 required={"name", "email", "password"},
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *                 @OA\Property(property="password", type="string", format="password", example="password123")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Registration successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="token", type="string", example="eyJ..."),
     *             @OA\Property(property="user", type="object", ref="#/components/schemas/User")
     *         )
     *     ),
     *     @OA\Response(response=400, description="Validation error")
     * )
     */
    private function register() {
        $data = json_decode(file_get_contents('php://input'), true);

        try {
            Validator::register($data);

            if ($this->userRepo->emailExists($data['email'])) {
                throw new Exception('Email already exists');
            }

            $userId = $this->userRepo->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password_hash' => Auth::hashPassword($data['password']),
                'role' => 'USER'
            ]);

            $token = JWTHandler::generateToken($userId, $data['email'], 'USER');

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'token' => $token,
                'user' => [
                    'id' => $userId,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'role' => 'USER'
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get all products with pagination
     */
    private function getProducts() {
        $page = $_GET['page'] ?? 1;
        $perPage = $_GET['per_page'] ?? 10;
        $sortBy = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'ASC';

        $products = $this->productRepo->all((int)$page, (int)$perPage, $sortBy, $order);
        $total = $this->productRepo->count();
        $totalPages = ceil($total / $perPage);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $products,
            'pagination' => [
                'page' => (int)$page,
                'per_page' => (int)$perPage,
                'total' => $total,
                'total_pages' => $totalPages
            ]
        ]);
    }

    /**
     * Get single product
     */
    private function getProduct(int $id) {
        $product = $this->productRepo->find($id);

        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Create new product (Admin only)
     */
    private function createProduct(array $user) {
        if ($user['role'] !== 'ADMIN') {
            http_response_code(403);
            exit(json_encode(['error' => 'Admin access required']));
        }

        $data = json_decode(file_get_contents('php://input'), true);

        try {
            Validator::product($data);

            $productId = $this->productRepo->create([
                'name' => $data['name'],
                'price' => $data['price'],
                'quantity_available' => $data['quantity_available']
            ]);

            $product = $this->productRepo->find($productId);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update product (Admin only)
     */
    private function updateProduct(int $id, array $user) {
        if ($user['role'] !== 'ADMIN') {
            http_response_code(403);
            exit(json_encode(['error' => 'Admin access required']));
        }

        $product = $this->productRepo->find($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);

        try {
            Validator::product($data);

            $this->productRepo->update($id, [
                'name' => $data['name'],
                'price' => $data['price'],
                'quantity_available' => $data['quantity_available']
            ]);

            $updatedProduct = $this->productRepo->find($id);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $updatedProduct
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete product (Admin only)
     */
    private function deleteProduct(int $id, array $user) {
        if ($user['role'] !== 'ADMIN') {
            http_response_code(403);
            exit(json_encode(['error' => 'Admin access required']));
        }

        $product = $this->productRepo->find($id);
        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            return;
        }

        $this->productRepo->delete($id);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * Purchase product
     */
    private function purchaseProduct(int $productId, array $user) {
        $data = json_decode(file_get_contents('php://input'), true);
        $quantity = (int)($data['quantity'] ?? 0);

        try {
            if ($quantity <= 0) {
                throw new Exception('Invalid quantity');
            }

            $product = $this->productRepo->find($productId);
            if (!$product) {
                throw new Exception('Product not found');
            }

            if (!$this->productRepo->checkStock($productId, $quantity)) {
                throw new Exception('Insufficient stock');
            }

            $this->productRepo->decreaseQuantity($productId, $quantity);

            $totalPrice = $product['price'] * $quantity;
            $transactionId = $this->transactionRepo->create([
                'user_id' => $user['userId'],
                'product_id' => $productId,
                'quantity' => $quantity,
                'total_price' => $totalPrice
            ]);

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Purchase completed successfully',
                'data' => [
                    'transaction_id' => $transactionId,
                    'product_name' => $product['name'],
                    'quantity' => $quantity,
                    'total_price' => $totalPrice
                ]
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get all transactions for user
     */
    private function getTransactions(array $user) {
        $page = $_GET['page'] ?? 1;
        $perPage = $_GET['per_page'] ?? 10;

        $transactions = $this->transactionRepo->findByUser($user['userId'], (int)$page, (int)$perPage);
        $total = $this->transactionRepo->countByUser($user['userId']);
        $totalPages = ceil($total / $perPage);

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $transactions,
            'pagination' => [
                'page' => (int)$page,
                'per_page' => (int)$perPage,
                'total' => $total,
                'total_pages' => $totalPages
            ]
        ]);
    }

    /**
     * Get single transaction
     */
    private function getTransaction(int $id, array $user) {
        $transaction = $this->transactionRepo->find($id);

        if (!$transaction || $transaction['user_id'] != $user['userId']) {
            http_response_code(404);
            echo json_encode(['error' => 'Transaction not found']);
            return;
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $transaction
        ]);
    }
}
