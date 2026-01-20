<?php
namespace App\Models;

use PDO;

class UserRepository {
    private const TABLE = 'users';

    public function __construct(private PDO $db) {}

    public function all(int $page = 1, int $perPage = 10): array {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT id, name, email, role FROM " . self::TABLE . " LIMIT ? OFFSET ?";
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
        $stmt = $this->db->prepare("SELECT id, name, email, role FROM " . self::TABLE . " WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT id, name, email, password_hash, role FROM " . self::TABLE . " WHERE email = ?");
        $stmt->execute([$email]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int {
        $sql = "INSERT INTO " . self::TABLE . " (name, email, password_hash, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['password_hash'],
            $data['role'] ?? 'USER'
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $fields = [];
        $values = [];
        foreach ($data as $key => $value) {
            if (in_array($key, ['name', 'email', 'role'])) {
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

    public function emailExists(string $email): bool {
        $stmt = $this->db->prepare("SELECT 1 FROM " . self::TABLE . " WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
}
