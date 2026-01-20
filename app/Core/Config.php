<?php
namespace App\Core;

/**
 * Configuration class to manage environment variables
 * Loads from .env file and provides access to configuration
 */
class Config {
    private static array $config = [];
    private static bool $loaded = false;

    /**
     * Load environment variables from .env file
     */
    public static function load(): void {
        if (self::$loaded) {
            return;
        }

        $envFile = __DIR__ . '/../../.env';

        if (!file_exists($envFile)) {
            self::$loaded = true;
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            // Skip comments and empty lines
            $trimmed = trim($line);
            if (empty($trimmed) || strpos($trimmed, '#') === 0) {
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

                self::$config[$key] = $value;
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }

        self::$loaded = true;
    }

    /**
     * Get configuration value
     * 
     * @param string $key Configuration key
     * @param mixed $default Default value if key not found
     * @return mixed Configuration value
     */
    public static function get(string $key, mixed $default = null): mixed {
        self::load();
        return self::$config[$key] ?? $_ENV[$key] ?? $default;
    }

    /**
     * Get all configuration
     * 
     * @return array All configuration values
     */
    public static function all(): array {
        self::load();
        return self::$config;
    }

    /**
     * Check if configuration key exists
     * 
     * @param string $key Configuration key
     * @return bool
     */
    public static function has(string $key): bool {
        self::load();
        return isset(self::$config[$key]) || isset($_ENV[$key]);
    }

    // Helper methods for common configurations

    public static function dbHost(): string {
        return self::get('DB_HOST', 'localhost');
    }

    public static function dbUser(): string {
        return self::get('DB_USER', 'root');
    }

    public static function dbPass(): string {
        return self::get('DB_PASS', '');
    }

    public static function dbName(): string {
        return self::get('DB_NAME', 'vending_machine');
    }

    public static function dbPort(): string {
        return self::get('DB_PORT', '3306');
    }

    public static function jwtSecret(): string {
        return self::get('JWT_SECRET', 'your-secret-key-change-this');
    }

    public static function jwtAlgorithm(): string {
        return self::get('JWT_ALGORITHM', 'HS256');
    }

    public static function jwtExpiry(): int {
        return (int) self::get('JWT_EXPIRY', 86400);
    }

    public static function appEnv(): string {
        return self::get('APP_ENV', 'development');
    }

    public static function appDebug(): bool {
        $debug = self::get('APP_DEBUG', 'false');
        return $debug === 'true' || $debug === '1' || $debug === true;
    }

    public static function apiBaseUrl(): string {
        return self::get('API_BASE_URL', 'http://localhost:8080');
    }

    public static function serverHost(): string {
        return self::get('SERVER_HOST', 'localhost');
    }

    public static function serverPort(): string {
        return self::get('SERVER_PORT', '8080');
    }

    public static function isProduction(): bool {
        return self::appEnv() === 'production';
    }

    public static function isDevelopment(): bool {
        return self::appEnv() === 'development';
    }
}
