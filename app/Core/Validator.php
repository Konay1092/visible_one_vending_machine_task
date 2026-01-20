<?php

namespace App\Core;

use Exception;

class Validator
{
    public static function product(array $data): void
    {
        if (empty($data['name']) || trim($data['name']) === '') {
            throw new Exception("Product name is required");
        }

        if (!isset($data['price']) || $data['price'] <= 0) {
            throw new Exception("Product price must be positive");
        }

        if (!isset($data['quantity_available']) || $data['quantity_available'] < 0) {
            throw new Exception("Product quantity cannot be negative");
        }

        if (strlen($data['name']) > 100) {
            throw new Exception("Product name must not exceed 100 characters");
        }

        if (!is_numeric($data['price'])) {
            throw new Exception("Product price must be a valid number");
        }

        if (!is_numeric($data['quantity_available']) || !ctype_digit((string)$data['quantity_available'])) {
            throw new Exception("Product quantity must be a valid integer");
        }
    }

    public static function login(array $data): void
    {
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Valid email is required");
        }

        if (empty($data['password'])) {
            throw new Exception("Password is required");
        }
    }

    public static function register(array $data): void
    {
        if (empty($data['name']) || trim($data['name']) === '') {
            throw new Exception("Name is required");
        }

        if (strlen($data['name']) > 100) {
            throw new Exception("Name must not exceed 100 characters");
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Valid email is required");
        }

        if (empty($data['password']) || strlen($data['password']) < 6) {
            throw new Exception("Password must be at least 6 characters");
        }

        if (empty($data['password_confirm']) || $data['password'] !== $data['password_confirm']) {
            throw new Exception("Passwords do not match");
        }
    }

    public static function user(array $data): void
    {
        if (empty($data['name']) || trim($data['name']) === '') {
            throw new Exception("User name is required");
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Valid email is required");
        }

        if (isset($data['role']) && !in_array($data['role'], ['ADMIN', 'USER'])) {
            throw new Exception("Invalid user role");
        }
    }
}
