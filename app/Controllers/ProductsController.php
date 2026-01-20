<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Validator;
use App\Models\ProductRepository;
use App\Models\TransactionRepository;
use Exception;
use PDO;

class ProductsController {
    private ProductRepository $productRepo;
    private TransactionRepository $transactionRepo;
    private PDO $db;

    public function __construct(ProductRepository $productRepo, PDO $db, TransactionRepository $transactionRepo = null) {
        $this->productRepo = $productRepo;
        $this->db = $db;
        $this->transactionRepo = $transactionRepo ?? new TransactionRepository($db);
    }

    public function index() {
        $page = $_GET['page'] ?? 1;
        $sortBy = $_GET['sort'] ?? 'id';
        $order = $_GET['order'] ?? 'ASC';
        
        $products = $this->productRepo->all((int)$page, 10, $sortBy, $order);
        $totalProducts = $this->productRepo->count();
        $totalPages = ceil($totalProducts / 10);
        $isAdmin = Auth::isAdmin();
        
        // require '../app/Views/products/index.php';
        require __DIR__ . '/../Views/products/index.php';
    }

    public function create() {
        Auth::requireAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Validator::product($_POST);
                
                $id = $this->productRepo->create([
                    'name' => $_POST['name'],
                    'price' => $_POST['price'],
                    'quantity_available' => $_POST['quantity_available']
                ]);
                
                $_SESSION['success'] = 'Product created successfully';
                header('Location: /products');
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }
        
        require __DIR__ . '/../Views/products/create.php';
    }

    public function edit($id) {
        Auth::requireAdmin();
        
        $product = $this->productRepo->find((int)$id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Validator::product($_POST);
                
                $this->productRepo->update((int)$id, [
                    'name' => $_POST['name'],
                    'price' => $_POST['price'],
                    'quantity_available' => $_POST['quantity_available']
                ]);
                
                $_SESSION['success'] = 'Product updated successfully';
                header('Location: /products');
                exit;
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }
        
        require __DIR__ . '/../Views/products/edit.php';
    }

    public function delete($id) {
        Auth::requireAdmin();
        
        $product = $this->productRepo->find((int)$id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found');
        }
        
        $this->productRepo->delete((int)$id);
        $_SESSION['success'] = 'Product deleted successfully';
        header('Location: /products');
        exit;
    }

    public function purchase($id) {
        Auth::requireAuth();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }
        
        try {
            $quantity = (int)$_POST['quantity'] ?? 0;
            
            if ($quantity <= 0) {
                throw new Exception('Invalid quantity');
            }
            
            $product = $this->productRepo->find((int)$id);
            if (!$product) {
                throw new Exception('Product not found');
            }
            
            if (!$this->productRepo->checkStock((int)$id, $quantity)) {
                throw new Exception('Insufficient stock available');
            }
            
            // Update product quantity
            $this->productRepo->decreaseQuantity((int)$id, $quantity);
            
            // Log transaction
            $totalPrice = $product['price'] * $quantity;
            $this->transactionRepo->create([
                'user_id' => Auth::user()['id'],
                'product_id' => (int)$id,
                'quantity' => $quantity,
                'total_price' => $totalPrice
            ]);
            
            $_SESSION['success'] = "Purchase completed! Total: $" . number_format($totalPrice, 2);
            header('Location: /products');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /products');
            exit;
        }
    }

    public function show($id) {
        $product = $this->productRepo->find((int)$id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found');
        }
        
        require __DIR__ . '/../Views/products/show.php';
    }
}