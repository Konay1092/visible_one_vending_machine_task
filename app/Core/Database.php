<?php

namespace App\Core;

use PDO;

class Database {
    private static ?PDO $db = null;

    public static function connect(): PDO {
        if (!self::$db) {
            if (!class_exists(Config::class)) {
                require_once __DIR__ . '/../../vendor/autoload.php';
            }

            // Load configuration
            Config::load();
            
            $host = Config::dbHost();
            $dbname = Config::dbName();
            $user = Config::dbUser();
            $pass = Config::dbPass();
            $port = Config::dbPort();
            
            self::$db = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }
        return self::$db;
    }

   

    public static function query(string $sql, array $params = []): \PDOStatement {
        $stmt = self::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function insert(string $table, array $data): int {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        self::query($sql, array_values($data));
        return (int) self::connect()->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $params = []): int {
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $sql = "UPDATE $table SET $set WHERE $where";
        $stmt = self::query($sql, array_merge(array_values($data), $params));
        return $stmt->rowCount();
    }

    public static function delete(string $table, string $where, array $params = []): int {
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }
}