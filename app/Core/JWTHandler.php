<?php
namespace App\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHandler {
    private static ?string $secret = null;
    private static ?string $algorithm = null;
    private static ?int $expiry = null;

    public static function generateToken(int $userId, string $email, string $role, ?int $expiresIn = null): string {
        self::loadConfig();
        
        if ($expiresIn === null) {
            $expiresIn = self::$expiry ?? 86400;
        }
        
        $issuedAt = time();
        $expire = $issuedAt + $expiresIn;

        $payload = [
            'iat' => $issuedAt,
            'exp' => $expire,
            'userId' => $userId,
            'email' => $email,
            'role' => $role
        ];

        return JWT::encode($payload, self::$secret, self::$algorithm);
    }

    public static function verifyToken(string $token): ?array {
        self::loadConfig();
        
        try {
            $decoded = JWT::decode($token, new Key(self::$secret, self::$algorithm));
            return (array) $decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function setSecret(string $secret): void {
        self::$secret = $secret;
    }

    /**
     * Load configuration from environment variables
     */
    private static function loadConfig(): void {
        if (self::$secret !== null) {
            return;
        }
        
        // Use Config class to load .env
        Config::load();
        
        self::$secret = Config::jwtSecret();
        self::$algorithm = Config::jwtAlgorithm();
        self::$expiry = Config::jwtExpiry();
    }

    /**
     * Load environment variables from .env file
     */
    private static function loadEnv(): void {
        $envFile = __DIR__ . '/../../.env';
        
        if (!file_exists($envFile)) {
            return;
        }
        
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            // Parse key=value
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                // Remove quotes if present
                if ((strpos($value, '"') === 0 && strrpos($value, '"') === strlen($value) - 1) ||
                    (strpos($value, "'") === 0 && strrpos($value, "'") === strlen($value) - 1)) {
                    $value = substr($value, 1, -1);
                }
                
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
}
