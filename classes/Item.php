<?php

require_once __DIR__ . '/../config/db.php';

class Item
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getTotalProducts(): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM items WHERE is_deleted = 0');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getTotalInventoryValue(): float
    {
        $stmt = $this->pdo->prepare('SELECT COALESCE(SUM(price * quantity), 0) FROM items WHERE is_deleted = 0');
        $stmt->execute();
        return (float) $stmt->fetchColumn();
    }

    public function getLowStockCount(): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM items WHERE is_deleted = 0 AND quantity <= low_stock_threshold');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getNearExpiryCount(int $days = 30): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM batches WHERE expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)');
        $stmt->execute(['days' => $days]);
        return (int) $stmt->fetchColumn();
    }

    public function getStockByCategory(): array
    {
        $stmt = $this->pdo->prepare('
            SELECT c.category_name, COALESCE(SUM(i.quantity), 0) as total_stock
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_deleted = 0
            GROUP BY c.id, c.category_name
            ORDER BY total_stock DESC
        ');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getExpiringBatches(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare('
            SELECT i.sku, i.name, b.batch_number, b.quantity, b.expiry_date,
                   DATEDIFF(b.expiry_date, CURDATE()) as days_until_expiry
            FROM batches b
            JOIN items i ON b.item_id = i.id
            WHERE b.expiry_date >= CURDATE() AND i.is_deleted = 0
            ORDER BY b.expiry_date ASC
            LIMIT :limit
        ');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll(?string $search = null, ?int $categoryId = null, bool $lowStockOnly = false): array
    {
        $sql = '
            SELECT i.id, i.sku, i.name, i.category_id, c.category_name, i.price, i.quantity, i.low_stock_threshold, i.created_at, i.updated_at
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_deleted = 0
        ';
        $params = [];

        if (!empty($search)) {
            $sql .= ' AND (i.sku LIKE :search OR i.name LIKE :search)';
            $params['search'] = '%' . trim($search) . '%';
        }

        if (!empty($categoryId) && $categoryId > 0) {
            $sql .= ' AND i.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        if ($lowStockOnly) {
            $sql .= ' AND i.quantity <= i.low_stock_threshold';
        }

        $sql .= ' ORDER BY i.id DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT i.id, i.sku, i.name, i.category_id, c.category_name, i.price, i.quantity, i.low_stock_threshold, i.is_deleted, i.created_at, i.updated_at
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.id = :id AND i.is_deleted = 0
        ');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function existsSku(string $sku, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM items WHERE LOWER(sku) = LOWER(:sku) AND id != :exclude_id AND is_deleted = 0');
            $stmt->execute(['sku' => trim($sku), 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM items WHERE LOWER(sku) = LOWER(:sku) AND is_deleted = 0');
            $stmt->execute(['sku' => trim($sku)]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int|bool
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO items (sku, name, category_id, price, quantity, low_stock_threshold)
            VALUES (:sku, :name, :category_id, :price, :quantity, :low_stock_threshold)
        ');
        $result = $stmt->execute([
            'sku'                 => trim($data['sku']),
            'name'                => trim($data['name']),
            'category_id'         => (int) $data['category_id'],
            'price'               => (float) $data['price'],
            'quantity'            => (int) ($data['quantity'] ?? 0),
            'low_stock_threshold' => (int) ($data['low_stock_threshold'] ?? 10),
        ]);
        return $result ? (int) $this->pdo->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare('
            UPDATE items
            SET sku = :sku,
                name = :name,
                category_id = :category_id,
                price = :price,
                quantity = :quantity,
                low_stock_threshold = :low_stock_threshold
            WHERE id = :id AND is_deleted = 0
        ');
        return $stmt->execute([
            'id'                  => $id,
            'sku'                 => trim($data['sku']),
            'name'                => trim($data['name']),
            'category_id'         => (int) $data['category_id'],
            'price'               => (float) $data['price'],
            'quantity'            => (int) $data['quantity'],
            'low_stock_threshold' => (int) $data['low_stock_threshold'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE items SET is_deleted = 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}

