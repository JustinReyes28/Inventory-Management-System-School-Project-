<?php

require_once __DIR__ . '/../config/db.php';

class Notification
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function getUnreadCount(int $userId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0');
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function getRecent(int $userId, int $limit = 10): array
    {
        $stmt = $this->pdo->prepare('
            SELECT id, type, title, message, link, is_read, created_at
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
            LIMIT :limit
        ');
        $stmt->bindValue('user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAll(int $userId, int $page = 1, int $limit = 20): array
    {
        $offset = ($page - 1) * $limit;
        $stmt = $this->pdo->prepare('
            SELECT id, type, title, message, link, is_read, created_at
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC
            LIMIT :limit OFFSET :offset
        ');
        $stmt->bindValue('user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(int $userId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = :user_id');
        $stmt->execute(['user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }

    public function markAsRead(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id');
        return $stmt->execute(['id' => $id, 'user_id' => $userId]);
    }

    public function markAllAsRead(int $userId): bool
    {
        $stmt = $this->pdo->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = :user_id AND is_read = 0');
        return $stmt->execute(['user_id' => $userId]);
    }

    public function create(int $userId, string $type, string $title, string $message, ?string $link = null): int|bool
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO notifications (user_id, type, title, message, link, is_read)
            VALUES (:user_id, :type, :title, :message, :link, 0)
        ');
        $result = $stmt->execute([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'link'    => $link,
        ]);
        return $result ? (int) $this->pdo->lastInsertId() : false;
    }

    public function createForAllUsers(string $type, string $title, string $message, ?string $link = null): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE 1=1');
        $stmt->execute();
        $userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $insertStmt = $this->pdo->prepare('
            INSERT INTO notifications (user_id, type, title, message, link, is_read)
            VALUES (:user_id, :type, :title, :message, :link, 0)
        ');
        foreach ($userIds as $uid) {
            $insertStmt->execute([
                'user_id' => $uid,
                'type'    => $type,
                'title'   => $title,
                'message' => $message,
                'link'    => $link,
            ]);
        }
        return true;
    }

    public function hasRecentNotification(int $userId, string $type, ?string $titlePrefix = null, int $withinSeconds = 3600): bool
    {
        $sql = 'SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND type = :type AND created_at >= NOW() - INTERVAL :seconds SECOND';
        $params = ['user_id' => $userId, 'type' => $type, 'seconds' => $withinSeconds];

        if ($titlePrefix) {
            $sql .= ' AND title LIKE :prefix';
            $params['prefix'] = $titlePrefix . '%';
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasRecentGlobalNotification(string $type, int $withinSeconds = 3600): bool
    {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(*) FROM notifications
            WHERE type = :type AND created_at >= NOW() - INTERVAL :seconds SECOND
            LIMIT 1
        ');
        $stmt->execute(['type' => $type, 'seconds' => $withinSeconds]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function hasRecentNotificationByMessage(string $type, string $messageContains, int $withinSeconds = 3600): bool
    {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(*) FROM notifications
            WHERE type = :type AND message LIKE :search AND created_at >= NOW() - INTERVAL :seconds SECOND
            LIMIT 1
        ');
        $stmt->execute([
            'type' => $type,
            'search' => '%' . $messageContains . '%',
            'seconds' => $withinSeconds,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
