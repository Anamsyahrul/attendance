<?php
/**
 * =======================================================================================
 * ENDPOINT UPDATE COMMAND - GREENHOUSE
 * =======================================================================================
 *
 * Arduino memanggil endpoint ini setelah berhasil mengeksekusi command
 *
 * GET /update_command.php?id=123
 *
 * Respon JSON:
 * {"ok": true}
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
    ];
    $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
} catch (PDOException $e) {
    echo json_encode(['ok' => false, 'error' => 'Database connection failed']);
    exit(1);
}

try {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Invalid command ID']);
        http_response_code(400);
        exit(1);
    }

    // Update command jadi executed
    $stmt = $pdo->prepare("
        UPDATE control_commands
        SET executed = 1, executed_at = NOW()
        WHERE id = :id
    ");

    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['ok' => true]);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Command not found']);
    }

} catch (PDOException $e) {
    error_log("Update command failed: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Failed to update command']);
}

