<?php
namespace App\Models;

use PDO;

class ProductRepository {
    private const TABLE = 'products';

    public function __construct(private PDO $db) {}

    public function all(int $page = 1, int $perPage = 10, string $sortBy = 'id', string $order = 'ASC'): array {
        $offset = ($page - 1) * $perPage;
        $sortBy = in_array($sortBy, ['id', 'name', 'price', 'quantity_available']) ? $sortBy : 'id';
        $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';
        
        $sql = "SELECT * FROM " . self::TABLE . " ORDER BY $sortBy $order LIMIT ? OFFSET ?";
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
        $stmt = $this->db->prepare("SELECT * FROM " . self::TABLE . " WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO " . self::TABLE . " (name, price, quantity_available) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$data['name'], $data['price'], $data['quantity_available']]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $values = [];
        foreach ($data as $key => $value) {
            if (in_array($key, ['name', 'price', 'quantity_available'])) {
                $fields[] = "$key = ?";
                $values[] = $value;
            }
        }
        $values[] = $id;
        
        $sql = "UPDATE " . self::TABLE . " SET " . implode(', ', $fields) . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM " . self::TABLE . " WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function decreaseQuantity(int $id, int $quantity): bool {
        $stmt = $this->db->prepare("UPDATE " . self::TABLE . " SET quantity_available = quantity_available - ? WHERE id = ? AND quantity_available >= ?");
        return $stmt->execute([$quantity, $id, $quantity]);
    }

    public function checkStock(int $id, int $quantity): bool {
        $product = $this->find($id);
        return $product && $product['quantity_available'] >= $quantity;
    }
}