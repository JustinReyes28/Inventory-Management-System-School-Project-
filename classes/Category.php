<?php

require_once __DIR__ . '/../config/db.php';

class Category
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->prepare('
            SELECT c.id, c.category_name, COUNT(i.id) AS product_count
            FROM categories c
            LEFT JOIN items i ON c.id = i.category_id AND i.is_deleted = 0
            GROUP BY c.id, c.category_name
            ORDER BY c.category_name ASC
        ');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, category_name FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function existsName(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE LOWER(category_name) = LOWER(:name) AND id != :exclude_id');
            $stmt->execute(['name' => trim($name), 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM categories WHERE LOWER(category_name) = LOWER(:name)');
            $stmt->execute(['name' => trim($name)]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $name): int|bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (category_name) VALUES (:name)');
        $result = $stmt->execute(['name' => trim($name)]);
        return $result ? (int) $this->pdo->lastInsertId() : false;
    }

    public function update(int $id, string $name): bool
    {
        $stmt = $this->pdo->prepare('UPDATE categories SET category_name = :name WHERE id = :id');
        return $stmt->execute(['name' => trim($name), 'id' => $id]);
    }

    public function delete(int $id): array
    {
        // Check for associated active items
        $stmtCheck = $this->pdo->prepare('SELECT COUNT(*) FROM items WHERE category_id = :id AND is_deleted = 0');
        $stmtCheck->execute(['id' => $id]);
        $itemCount = (int) $stmtCheck->fetchColumn();

        if ($itemCount > 0) {
            return [
                'success' => false,
                'message' => "Cannot delete category. There are {$itemCount} active product(s) linked to this category."
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM categories WHERE id = :id');
        $result = $stmt->execute(['id' => $id]);
        if ($result) {
            return ['success' => true, 'message' => 'Category deleted successfully.'];
        }

        return ['success' => false, 'message' => 'Failed to delete category from database.'];
    }
}
