<?php
$host = '127.0.0.1';
$nama_db = 'ujian_bulan2';
$user = 'root';
$pass = '';

$dsn = "mysql:host=$host;dbname=$nama_db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Koneksi database gagal');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
