<?php
require_once __DIR__ . '/../bootstrap.php';
header('Content-Type: application/json');

try {
    $pdo = pdo();
    $tz = new DateTimeZone(env('APP_TZ', 'Asia/Jakarta'));
    $now = new DateTime('now', $tz);

    $latestRow = $pdo->query('SELECT id, ts, device_id FROM attendance ORDER BY ts DESC LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    $lastTs = null;
    $lastAgeSeconds = null;
    if ($latestRow && !empty($latestRow['ts'])) {
        $lastTs = new DateTime($latestRow['ts'], $tz);
        $lastAgeSeconds = max(0, $now->getTimestamp() - $lastTs->getTimestamp());
    }

    $todayStart = new DateTime('today', $tz);
    $todayEnd = (clone $todayStart)->modify('+1 day');
    $stmt = $pdo->prepare('SELECT COUNT(*) AS cnt_all, COUNT(DISTINCT uid_hex) AS cnt_unique, SUM(device_id = "manual") AS cnt_manual FROM attendance WHERE ts >= ? AND ts < ?');
    $stmt->execute([$todayStart->format('Y-m-d H:i:s'), $todayEnd->format('Y-m-d H:i:s')]);
    $todayStats = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['cnt_all'=>0,'cnt_unique'=>0,'cnt_manual'=>0];

    echo json_encode([
        'ok' => true,
        'server_time' => $now->format(DateTime::ATOM),
        'last_event' => $lastTs ? $lastTs->format(DateTime::ATOM) : null,
        'last_event_device' => $latestRow['device_id'] ?? null,
        'last_event_age_seconds' => $lastAgeSeconds,
        'today_total' => (int)($todayStats['cnt_all'] ?? 0),
        'today_unique' => (int)($todayStats['cnt_unique'] ?? 0),
        'today_manual' => (int)($todayStats['cnt_manual'] ?? 0),
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
