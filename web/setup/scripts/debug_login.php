<?php
require __DIR__ . '/../../bootstrap.php';

echo "<h3>Debug Login</h3>";

try {
    $pdo = pdo();

    // Cek apakah tabel users ada
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() === 0) {
        echo "ERROR: Tabel users tidak ditemukan!<br>";
        exit;
    }
    echo "✓ Tabel users ditemukan<br>";

    // Cek admin user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute(['admin']);
    $user = $stmt->fetch();

    if (!$user) {
        echo "ERROR: Admin user tidak ditemukan!<br>";
        echo "Membuat admin user...<br>";

        $stmt = $pdo->prepare('INSERT INTO users (name, username, password, role, is_active) VALUES(?,?,?,?,?)');
        $password = password_hash('admin', PASSWORD_BCRYPT);
        $stmt->execute(['Administrator', 'admin', $password, 'admin', 1]);
        echo "✓ Admin user dibuat<br>";

        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute(['admin']);
        $user = $stmt->fetch();
    }

    echo "✓ Admin user ditemukan:<br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Username: " . $user['username'] . "<br>";
    echo "Role: " . $user['role'] . "<br>";
    echo "Active: " . ($user['is_active'] ? 'Yes' : 'No') . "<br>";

    // Test password verification
    $testPassword = 'admin';
    $isValid = password_verify($testPassword, $user['password']);
    echo "Password 'admin' valid: " . ($isValid ? 'YES' : 'NO') . "<br>";

    if (!$isValid) {
        echo "Memperbaiki password...<br>";
        $newPassword = password_hash('admin', PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE username = ?');
        $stmt->execute([$newPassword, 'admin']);
        echo "✓ Password diperbaiki<br>";
    }

    echo "<br><a href='/kehadiran/web/public/login.php'>Coba Login</a>";
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage();
}
