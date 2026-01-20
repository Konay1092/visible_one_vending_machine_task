<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Validator;
use App\Models\UserRepository;
use Exception;

class AuthController {
    public function __construct(private UserRepository $userRepo) {}

    public function loginPage() {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function registerPage() {
        require __DIR__ . '/../Views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        try {
            Validator::login($_POST);

            $user = $this->userRepo->findByEmail($_POST['email']);
            if (!$user || !Auth::verifyPassword($_POST['password'], $user['password_hash'])) {
                throw new Exception('Invalid email or password');
            }

            Auth::login($user['id'], $user['name'], $user['email'], $user['role']);
            $_SESSION['success'] = 'Logged in successfully';
            header('Location: /products');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /login');
            exit;
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method not allowed');
        }

        try {
            Validator::register($_POST);

            if ($this->userRepo->emailExists($_POST['email'])) {
                throw new Exception('Email already exists');
            }

            $userId = $this->userRepo->create([
                'name' => $_POST['name'],
                'email' => $_POST['email'],
                'password_hash' => Auth::hashPassword($_POST['password']),
                'role' => 'USER'
            ]);

            Auth::login($userId, $_POST['name'], $_POST['email'], 'USER');
            $_SESSION['success'] = 'Registered successfully';
            header('Location: /products');
            exit;
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /register');
            exit;
        }
    }

    public function logout() {
        Auth::logout();
        $_SESSION['success'] = 'Logged out successfully';
        header('Location: /');
        exit;
    }
}
