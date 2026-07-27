<?php

require_once __DIR__ . '/../config/db.php';

class Batch
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getAll(?int $itemId = null): array
    {
        $sql = '
            SELECT b.id, b.item_id, i.name AS item_name, b.batch_number, b.quantity,
                   b.expiry_date, b.created_at,
                   CASE
                       WHEN DATEDIFF(b.expiry_date, CURDATE()) < 0  THEN \'Expired\'
                       WHEN DATEDIFF(b.expiry_date, CURDATE()) <= 30 THEN \'Near Expiry\'
                       ELSE \'Safe\'
                   END AS status
            FROM batches b
            JOIN items i ON b.item_id = i.id
            WHERE 1=1
        ';
        $params = [];

        if (!empty($itemId) && $itemId > 0) {
            $sql .= ' AND b.item_id = :item_id';
            $params['item_id'] = $itemId;
        }

        $sql .= ' ORDER BY b.id DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getNearExpiry(int $days = 30): array
    {
        $stmt = $this->pdo->prepare('
            SELECT b.id, b.item_id, i.name AS item_name, b.batch_number, b.quantity,
                   b.expiry_date, b.created_at,
                   DATEDIFF(b.expiry_date, CURDATE()) AS days_until_expiry
            FROM batches b
            JOIN items i ON b.item_id = i.id
            WHERE b.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)
            ORDER BY b.expiry_date ASC
        ');
        $stmt->execute(['days' => $days]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT b.id, b.item_id, i.name AS item_name, b.batch_number, b.quantity,
                   b.expiry_date, b.created_at,
                   CASE
                       WHEN DATEDIFF(b.expiry_date, CURDATE()) < 0  THEN \'Expired\'
                       WHEN DATEDIFF(b.expiry_date, CURDATE()) <= 30 THEN \'Near Expiry\'
                       ELSE \'Safe\'
                   END AS status
            FROM batches b
            JOIN items i ON b.item_id = i.id
            WHERE b.id = :id
        ');
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int|bool
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO batches (item_id, batch_number, quantity, expiry_date)
            VALUES (:item_id, :batch_number, :quantity, :expiry_date)
        ');
        $result = $stmt->execute([
            'item_id'      => (int) $data['item_id'],
            'batch_number' => trim($data['batch_number']),
            'quantity'     => (int) ($data['quantity'] ?? 0),
            'expiry_date'  => $data['expiry_date'],
        ]);
        return $result ? (int) $this->pdo->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare('
            UPDATE batches
            SET item_id = :item_id,
                batch_number = :batch_number,
                quantity = :quantity,
                expiry_date = :expiry_date
            WHERE id = :id
        ');
        return $stmt->execute([
            'id'           => $id,
            'item_id'      => (int) $data['item_id'],
            'batch_number' => trim($data['batch_number']),
            'quantity'     => (int) $data['quantity'],
            'expiry_date'  => $data['expiry_date'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM batches WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
