<?php
namespace App\Core;

class Auth {
    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function isAuthenticated(): bool {
        return self::user() !== null;
    }

    public static function isAdmin(): bool {
        return self::isAuthenticated() && self::user()['role'] === 'ADMIN';
    }

    public static function requireAuth(): void {
        if (!self::isAuthenticated()) {
            http_response_code(401);
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin(): void {
        if (!self::isAdmin()) {
            http_response_code(403);
            exit('Forbidden: Admin access required');
        }
    }

    public static function login(int $userId, string $name, string $email, string $role): void {
        $_SESSION['user'] = [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'role' => $role
        ];
    }

    public static function logout(): void {
        session_destroy();
    }

    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT);
    }

    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }
}