<?php

require_once __DIR__ . '/../config/db.php';

class Report
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getLowStockReport(?int $categoryId = null): array
    {
        $sql = '
            SELECT i.id, i.sku, i.name, i.category_id, c.category_name,
                   i.price, i.quantity, i.low_stock_threshold,
                   (i.price * i.quantity) AS stock_value
            FROM items i
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_deleted = 0
              AND i.quantity <= i.low_stock_threshold
        ';
        $params = [];

        if (!empty($categoryId) && $categoryId > 0) {
            $sql .= ' AND i.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY (i.quantity * 1.0 / i.low_stock_threshold) ASC, i.name ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getLowStockTotalValue(?int $categoryId = null): float
    {
        $sql = '
            SELECT COALESCE(SUM(i.price * i.quantity), 0)
            FROM items i
            WHERE i.is_deleted = 0
              AND i.quantity <= i.low_stock_threshold
        ';
        $params = [];

        if (!empty($categoryId) && $categoryId > 0) {
            $sql .= ' AND i.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (float) $stmt->fetchColumn();
    }

    public function getExpiryReport(int $days = 30): array
    {
        $stmt = $this->pdo->prepare('
            SELECT b.id, b.batch_number, b.quantity, b.expiry_date, b.created_at,
                   i.id AS item_id, i.sku, i.name AS item_name,
                   c.id AS category_id, c.category_name,
                   DATEDIFF(b.expiry_date, CURDATE()) AS days_until_expiry
            FROM batches b
            JOIN items i ON b.item_id = i.id
            JOIN categories c ON i.category_id = c.id
            WHERE i.is_deleted = 0
              AND (b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)
                   OR b.expiry_date < CURDATE())
            ORDER BY b.expiry_date ASC
        ');
        $stmt->execute(['days' => $days]);
        return $stmt->fetchAll();
    }

    public function getExpiryCounts(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                SUM(CASE WHEN b.expiry_date < CURDATE() THEN 1 ELSE 0 END) AS expired,
                SUM(CASE WHEN DATEDIFF(b.expiry_date, CURDATE()) BETWEEN 1 AND 30 THEN 1 ELSE 0 END) AS within_30,
                SUM(CASE WHEN DATEDIFF(b.expiry_date, CURDATE()) BETWEEN 31 AND 60 THEN 1 ELSE 0 END) AS within_60,
                SUM(CASE WHEN DATEDIFF(b.expiry_date, CURDATE()) BETWEEN 61 AND 90 THEN 1 ELSE 0 END) AS within_90
            FROM batches b
            JOIN items i ON b.item_id = i.id
            WHERE i.is_deleted = 0
        ");
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getActivitySummaryReport(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $sql = '
            SELECT u.id AS user_id, u.full_name, r.role_name,
                   al.action_type, COUNT(*) AS action_count
            FROM activity_log al
            JOIN users u ON al.user_id = u.id
            JOIN roles r ON u.role_id = r.id
            WHERE 1=1
        ';
        $params = [];

        if (!empty($dateFrom)) {
            $sql .= ' AND al.created_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if (!empty($dateTo)) {
            $sql .= ' AND al.created_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }

        $sql .= ' GROUP BY u.id, u.full_name, r.role_name, al.action_type
                  ORDER BY u.full_name ASC, al.action_type ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getTotalActionCount(?string $dateFrom = null, ?string $dateTo = null): int
    {
        $sql = 'SELECT COUNT(*) FROM activity_log WHERE 1=1';
        $params = [];

        if (!empty($dateFrom)) {
            $sql .= ' AND created_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if (!empty($dateTo)) {
            $sql .= ' AND created_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getReportSummaryMetrics(): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                (SELECT COUNT(*) FROM items WHERE is_deleted = 0 AND quantity <= low_stock_threshold) AS low_stock_count,
                (SELECT COALESCE(SUM(price * quantity), 0) FROM items WHERE is_deleted = 0 AND quantity <= low_stock_threshold) AS low_stock_value,
                (SELECT COUNT(*) FROM batches b JOIN items i ON b.item_id = i.id WHERE i.is_deleted = 0 AND b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)) AS expiring_30,
                (SELECT COUNT(*) FROM activity_log) AS total_actions
        ");
        $stmt->execute();
        return $stmt->fetch();
    }
}
