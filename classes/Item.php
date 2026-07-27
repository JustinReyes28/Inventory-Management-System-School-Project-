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
}
