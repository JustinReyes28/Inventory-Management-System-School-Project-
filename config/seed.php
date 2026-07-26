<?php
// Seeder for initial Admin user setup
require_once __DIR__ . '/db.php';

try {
    $pdo = getDBConnection();

    // Check if roles exist, insert default roles if missing
    $stmt = $pdo->query('SELECT COUNT(*) FROM roles');
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO roles (id, role_name) VALUES (1, 'Admin'), (2, 'Employee')");
        echo "<p>Roles seeded successfully.</p>";
    }

    // Check if admin user exists
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
    $stmt->execute(['username' => 'admin']);

    if ($stmt->fetchColumn() == 0) {
        $hash = password_hash('Admin@1234', PASSWORD_BCRYPT);
        $insert = $pdo->prepare('
            INSERT INTO users (full_name, username, password_hash, role_id) 
            VALUES (:full_name, :username, :password_hash, :role_id)
        ');
        $insert->execute([
            'full_name' => 'System Administrator',
            'username' => 'admin',
            'password_hash' => $hash,
            'role_id' => 1
        ]);
        echo "<div style='font-family: sans-serif; padding: 20px; background: #e6fffa; border: 1px solid #20c9a6; border-radius: 8px;'>";
        echo "<h2 style='color: #0d9488;'>Database Seeded Successfully!</h2>";
        echo "<p>Default admin account created:</p>";
        echo "<ul><li><strong>Username:</strong> admin</li><li><strong>Password:</strong> Admin@1234</li></ul>";
        echo "<p><em>Note: Please delete or secure this file (<code>config/seed.php</code>) after running.</em></p>";
        echo "<a href='../index.php?page=login' style='display: inline-block; padding: 10px 20px; background: #20c9a6; color: white; text-decoration: none; border-radius: 6px;'>Go to Login Page</a>";
        echo "</div>";
    } else {
        echo "<div style='font-family: sans-serif; padding: 20px; background: #fefcbf; border: 1px solid #d69e2e; border-radius: 8px;'>";
        echo "<h3 style='color: #b7791f;'>Admin User Already Exists!</h3>";
        echo "<p>Username <strong>admin</strong> is already present in the database.</p>";
        echo "<a href='../index.php?page=login' style='display: inline-block; padding: 10px 20px; background: #20c9a6; color: white; text-decoration: none; border-radius: 6px;'>Go to Login Page</a>";
        echo "</div>";
    }
} catch (Exception $e) {
    echo "<div style='font-family: sans-serif; padding: 20px; background: #fff5f5; border: 1px solid #e53e3e; border-radius: 8px;'>";
    echo "<h3 style='color: #c53030;'>Seeding Failed!</h3>";
    echo "<p>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}
