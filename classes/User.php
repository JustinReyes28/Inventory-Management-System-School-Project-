<?php
// User class for authentication and account queries

require_once __DIR__ . '/../config/db.php';

class User
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = getDBConnection();
    }

    public function login(string $username, string $password)
    {
        $stmt = $this->pdo->prepare('
            SELECT u.id, u.full_name, u.username, u.password_hash, u.role_id, r.role_name AS role
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.username = :username
            LIMIT 1
        ');

        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        }

        return false;
    }

    public function getUserById(int $id)
    {
        $stmt = $this->pdo->prepare('
            SELECT u.id, u.full_name, u.username, u.role_id, r.role_name AS role, u.created_at
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.id = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->prepare('
            SELECT u.id, u.full_name, u.username, r.role_name AS role, u.created_at
            FROM users u
            JOIN roles r ON u.role_id = r.id
            ORDER BY u.full_name ASC
        ');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createUser(string $fullName, string $username, string $password, int $roleId): int|false
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('
            INSERT INTO users (full_name, username, password_hash, role_id)
            VALUES (:full_name, :username, :password_hash, :role_id)
        ');
        $success = $stmt->execute([
            'full_name'     => $fullName,
            'username'      => $username,
            'password_hash' => $hash,
            'role_id'       => $roleId,
        ]);
        return $success ? (int) $this->pdo->lastInsertId() : false;
    }

    public function updateUser(int $id, string $fullName, string $username, int $roleId, ?string $password = null): bool
    {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare('
                UPDATE users SET full_name = :full_name, username = :username, password_hash = :password_hash, role_id = :role_id
                WHERE id = :id
            ');
            return $stmt->execute([
                'full_name'     => $fullName,
                'username'      => $username,
                'password_hash' => $hash,
                'role_id'       => $roleId,
                'id'            => $id,
            ]);
        }

        $stmt = $this->pdo->prepare('
            UPDATE users SET full_name = :full_name, username = :username, role_id = :role_id
            WHERE id = :id
        ');
        return $stmt->execute([
            'full_name' => $fullName,
            'username'  => $username,
            'role_id'   => $roleId,
            'id'        => $id,
        ]);
    }

    public function deleteUser(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countAdmins(): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE role_id = 1');
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function existsUsername(string $username, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->pdo->prepare('
                SELECT COUNT(*) FROM users WHERE username = :username AND id != :exclude_id
            ');
            $stmt->execute(['username' => $username, 'exclude_id' => $excludeId]);
        } else {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
            $stmt->execute(['username' => $username]);
        }
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getRoles(): array
    {
        $stmt = $this->pdo->prepare('SELECT id, role_name FROM roles ORDER BY id ASC');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
