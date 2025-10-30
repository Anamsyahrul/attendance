<?php
/**
 * =======================================================================================
 * ENDPOINT KONTROL MANUAL - GREENHOUSE
 * =======================================================================================
 *
 * Menerima command POST/GET dari web untuk mengontrol kipas dan pompa
 * Arduino akan mempolling endpoint ini untuk mengambil command baru
 *
 * Contoh penggunaan dari web:
 * POST /control.php dengan JSON: {"fan1": 1, "fan2": 0, "pompa": 1}
 * GET /control.php?fan1=1&fan2=0&pompa=0
 *
 * Respon JSON:
 * {"ok": true, "id": 123, "message": "Command queued"}
 * {"ok": false, "error": "..."}
 * =======================================================================================
 */

header('Content-Type: application/json');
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
    echo json_encode(['ok' => false, 'error' => 'Database connection failed']);
    http_response_code(500);
    exit(1);
}

try {
    // Ambil parameter dari POST (JSON) atau GET
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $fan1  = isset($input['fan1']) ? intval($input['fan1']) : 0;
        $fan2  = isset($input['fan2']) ? intval($input['fan2']) : 0;
        $pompa = isset($input['pompa']) ? intval($input['pompa']) : 0;
    } else {
        // GET method untuk kemudahan testing
        $fan1  = isset($_GET['fan1']) ? intval($_GET['fan1']) : 0;
        $fan2  = isset($_GET['fan2']) ? intval($_GET['fan2']) : 0;
        $pompa = isset($_GET['pompa']) ? intval($_GET['pompa']) : 0;
    }

    // Normalisasi
    $fan1  = ($fan1 != 0) ? 1 : 0;
    $fan2  = ($fan2 != 0) ? 1 : 0;
    $pompa = ($pompa != 0) ? 1 : 0;

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;

    // Simpan command ke database (belum dieksekusi)
    $stmt = $pdo->prepare("
        INSERT INTO control_commands (fan1, fan2, pompa, ip)
        VALUES (:fan1, :fan2, :pompa, :ip)
    ");

    $stmt->execute([
        ':fan1'  => $fan1,
        ':fan2'  => $fan2,
        ':pompa' => $pompa,
        ':ip'    => $ip
    ]);

    $insertId = $pdo->lastInsertId();

    echo json_encode([
        'ok' => true,
        'id' => intval($insertId),
        'message' => 'Command queued',
        'fan1' => $fan1,
        'fan2' => $fan2,
        'pompa' => $pompa
    ]);

} catch (PDOException $e) {
    error_log("Control command failed: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Failed to save command']);
    http_response_code(500);
}

