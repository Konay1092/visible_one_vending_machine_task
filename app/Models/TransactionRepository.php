<?php
namespace App\Models;

use PDO;

class TransactionRepository {
    private const TABLE = 'transactions';

    public function __construct(private PDO $db) {}

    public function all(int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT t.*, u.name as user_name, p.name as product_name 
                FROM " . self::TABLE . " t
                LEFT JOIN users u ON t.user_id = u.id
                LEFT JOIN products p ON t.product_id = p.id
                ORDER BY t.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) as count FROM " . self::TABLE)->fetch()['count'];
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT t.*, u.name as user_name, p.name as product_name 
                                    FROM " . self::TABLE . " t
                                    LEFT JOIN users u ON t.user_id = u.id
                                    LEFT JOIN products p ON t.product_id = p.id
                                    WHERE t.id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByUser(int $userId, int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT t.*, p.name as product_name 
                FROM " . self::TABLE . " t
                LEFT JOIN products p ON t.product_id = p.id
                WHERE t.user_id = ?
                ORDER BY t.created_at DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $perPage, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): int {
        $sql = "INSERT INTO " . self::TABLE . " (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['user_id'] ?? null,
            $data['product_id'],
            $data['quantity'],
            $data['total_price']
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function countByUser(int $userId): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM " . self::TABLE . " WHERE user_id = ?");
        $stmt->execute([$userId]);
        return (int) $stmt->fetch()['count'];
    }
}
