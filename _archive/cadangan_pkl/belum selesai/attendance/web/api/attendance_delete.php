<?php
require_once __DIR__ . '/../bootstrap.php';
require_login();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method Not Allowed']);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'ID tidak valid']);
    exit;
}

try {
    $pdo = pdo();
    $stmt = $pdo->prepare('SELECT id, ts, uid_hex, device_id, user_id FROM attendance WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Data tidak ditemukan']);
        exit;
    }

    $del = $pdo->prepare('DELETE FROM attendance WHERE id = ?');
    $del->execute([$id]);

    audit_log('delete_attendance', 'attendance', $id, [
        'ts' => $row['ts'],
        'uid_hex' => $row['uid_hex'],
        'device_id' => $row['device_id'],
        'user_id' => $row['user_id'],
    ]);

    echo json_encode(['ok' => true]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
