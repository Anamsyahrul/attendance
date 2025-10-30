<?php
/**
 * =======================================================================================
 * ENDPOINT INPUT DATA TELEMETRI - GREENHOUSE
 * =======================================================================================
 *
 * Menerima data GET dari Arduino dan menyimpan ke database MySQL
 *
 * Contoh URL yang dikirim dari Arduino ESP-01:
 * GET http://192.168.1.10/greenhouse/input.php?suhu=32.5&lembab=45.2&fan1=1&fan2=1&pompa=0
 *
 * Respon JSON:
 * {"ok": true, "id": 123} - Berhasil
 * {"ok": false, "error": "..."} - Gagal
 * =======================================================================================
 */

// Set header JSON
header('Content-Type: application/json');

// Koneksi database
require_once __DIR__ . '/config.php';

try {
    $config = require __DIR__ . '/config.php';

    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $config['username'], $config['password'], $options);

} catch (PDOException $e) {
    // Jangan expose detail error di production
    echo json_encode(['ok' => false, 'error' => 'Database connection failed']);
    http_response_code(500);
    exit(1);
}

try {
    // Ambil dan validasi parameter GET
    $suhu   = isset($_GET['suhu'])   ? floatval($_GET['suhu'])   : null;
    $lembab = isset($_GET['lembab']) ? floatval($_GET['lembab']) : null;
    $fan1   = isset($_GET['fan1'])   ? intval($_GET['fan1'])    : 0;
    $fan2   = isset($_GET['fan2'])   ? intval($_GET['fan2'])    : 0;
    $pompa  = isset($_GET['pompa'])  ? intval($_GET['pompa'])   : 0;

    // Normalisasi boolean (pastikan 0 atau 1)
    $fan1  = ($fan1 != 0) ? 1 : 0;
    $fan2  = ($fan2 != 0) ? 1 : 0;
    $pompa = ($pompa != 0) ? 1 : 0;

    // Ambil IP pengirim
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    // Validasi nilai jika diset
    if ($suhu !== null && ($suhu < -50 || $suhu > 100)) {
        echo json_encode(['ok' => false, 'error' => 'Invalid temperature range']);
        http_response_code(400);
        exit(1);
    }

    if ($lembab !== null && ($lembab < 0 || $lembab > 100)) {
        echo json_encode(['ok' => false, 'error' => 'Invalid humidity range']);
        http_response_code(400);
        exit(1);
    }

    // Insert ke database via prepared statement
    $stmt = $pdo->prepare("
        INSERT INTO telemetry (suhu_c, lembab_pct, fan1, fan2, pompa, ip)
        VALUES (:suhu, :lembab, :fan1, :fan2, :pompa, :ip)
    ");

    $stmt->execute([
        ':suhu'   => $suhu,
        ':lembab' => $lembab,
        ':fan1'   => $fan1,
        ':fan2'   => $fan2,
        ':pompa'  => $pompa,
        ':ip'     => $ip
    ]);

    // Kembalikan ID record yang baru di-insert
    $insertId = $pdo->lastInsertId();

    echo json_encode([
        'ok' => true,
        'id' => intval($insertId)
    ]);

} catch (PDOException $e) {
    // Log error (di production gunakan error_log atau logger)
    error_log("Telemetry insert failed: " . $e->getMessage());

    echo json_encode([
        'ok' => false,
        'error' => 'Failed to save data'
    ]);
    http_response_code(500);
}

