<?php

require_once __DIR__ . '/../config/db.php';

class ActivityLog
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getRecentLogs(int $limit = 10): array
    {
        $stmt = $this->pdo->prepare('
            SELECT al.id, al.user_id, al.item_id, al.action_type,
                   al.old_quantity, al.new_quantity, al.description, al.created_at,
                   u.full_name AS user_name,
                   i.name AS item_name
            FROM activity_log al
            LEFT JOIN users u ON al.user_id = u.id
            LEFT JOIN items i ON al.item_id = i.id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function log(?int $userId, ?int $itemId, string $actionType, ?int $oldQuantity = null, ?int $newQuantity = null, ?string $description = null): bool
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO activity_log (user_id, item_id, action_type, old_quantity, new_quantity, description)
            VALUES (:user_id, :item_id, :action_type, :old_quantity, :new_quantity, :description)
        ');
        return $stmt->execute([
            'user_id'      => $userId,
            'item_id'      => $itemId,
            'action_type'  => $actionType,
            'old_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'description'  => $description,
        ]);
    }

    public function getAll(int $page = 1, int $limit = 20, ?int $userId = null, ?string $action = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $sql = '
            SELECT al.id, al.user_id, al.item_id, al.action_type,
                   al.old_quantity, al.new_quantity, al.description, al.created_at,
                   u.full_name AS user_name,
                   i.name AS item_name
            FROM activity_log al
            LEFT JOIN users u ON al.user_id = u.id
            LEFT JOIN items i ON al.item_id = i.id
            WHERE 1=1
        ';
        $params = [];

        if (!empty($userId) && $userId > 0) {
            $sql .= ' AND al.user_id = :user_id';
            $params['user_id'] = $userId;
        }
        if (!empty($action)) {
            $sql .= ' AND al.action_type = :action';
            $params['action'] = $action;
        }
        if (!empty($dateFrom)) {
            $sql .= ' AND al.created_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if (!empty($dateTo)) {
            $sql .= ' AND al.created_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }

        $sql .= ' ORDER BY al.created_at DESC';

        $offset = ($page - 1) * $limit;
        $sql .= ' LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(?int $userId = null, ?string $action = null, ?string $dateFrom = null, ?string $dateTo = null): int
    {
        $sql = '
            SELECT COUNT(*)
            FROM activity_log al
            WHERE 1=1
        ';
        $params = [];

        if (!empty($userId) && $userId > 0) {
            $sql .= ' AND al.user_id = :user_id';
            $params['user_id'] = $userId;
        }
        if (!empty($action)) {
            $sql .= ' AND al.action_type = :action';
            $params['action'] = $action;
        }
        if (!empty($dateFrom)) {
            $sql .= ' AND al.created_at >= :date_from';
            $params['date_from'] = $dateFrom . ' 00:00:00';
        }
        if (!empty($dateTo)) {
            $sql .= ' AND al.created_at <= :date_to';
            $params['date_to'] = $dateTo . ' 23:59:59';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }
}

