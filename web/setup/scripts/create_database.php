<?php
// create_database.php: buat database jika belum ada, lalu jalankan installer
ini_set('display_errors', 1);
ini_set('log_errors', 1);

$config = require __DIR__ . '/../../config.php';

try {
    $host = $config['DB_HOST'] ?? '127.0.0.1';
    $user = $config['DB_USER'] ?? 'root';
    $pass = $config['DB_PASS'] ?? '';
    $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', $config['DB_NAME'] ?? 'kehadiran_db');

    // Pakai koneksi TCP eksplisit (hindari fallback ke UNIX socket)
    $dsn = 'mysql:host=' . $host . ';port=3306;charset=utf8mb4';
    $opt = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $opt);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "OK: Database ensured.\n";
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error creating DB: ' . $e->getMessage();
    exit;
}

// jalankan installer migrasi
require __DIR__ . '/../install/migrate.php';
