<?php
/**
 * =======================================================================================
 * ENDPOINT POLLING COMMAND - GREENHOUSE
 * =======================================================================================
 *
 * Arduino memanggil endpoint ini untuk mengambil command baru yang belum dieksekusi
 * Setelah mendapat command, Arduino wajib memanggil update_command.php untuk mark executed
 *
 * Respon JSON:
 * {"ok": true, "command": {"id": 123, "fan1": 1, "fan2": 0, "pompa": 1}}
 * {"ok": true, "command": null} - Tidak ada command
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
    // Ambil command yang belum dieksekusi (FIFO)
    $stmt = $pdo->prepare("
        SELECT id, fan1, fan2, pompa, created_at
        FROM control_commands
        WHERE executed = 0
        ORDER BY created_at ASC
        LIMIT 1
    ");

    $stmt->execute();
    $command = $stmt->fetch();

    if ($command) {
        echo json_encode([
            'ok' => true,
            'command' => [
                'id' => intval($command['id']),
                'fan1' => intval($command['fan1']),
                'fan2' => intval($command['fan2']),
                'pompa' => intval($command['pompa'])
            ]
        ]);
    } else {
        // Tidak ada command baru
        echo json_encode([
            'ok' => true,
            'command' => null
        ]);
    }

} catch (PDOException $e) {
    error_log("Get command failed: " . $e->getMessage());
    echo json_encode(['ok' => false, 'error' => 'Failed to get command']);
}

