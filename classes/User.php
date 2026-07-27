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

    /**
     * Authenticates user with username and password.
     *
     * @param string $username
     * @param string $password
     * @return array|false User details array without password_hash, or false if auth fails.
     */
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

    /**
     * Retrieves user profile details by ID.
     *
     * @param int $id
     * @return array|false
     */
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
}
