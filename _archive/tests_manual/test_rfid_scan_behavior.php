<?php
// Test untuk menunjukkan behavior sistem ketika ada scan RFID
require_once 'attendance/web/bootstrap.php';

echo "=== TEST RFID SCAN BEHAVIOR ===\n\n";

$pdo = pdo();

echo "1. Cek Konfigurasi Sistem...\n";
$autoCreate = (bool) env('AUTO_CREATE_UNKNOWN', false);
echo "AUTO_CREATE_UNKNOWN: " . ($autoCreate ? 'true' : 'false') . "\n";

echo "\n2. Cek Data User yang Ada...\n";
$sql = 'SELECT id, name, uid_hex, room FROM users ORDER BY name';
$st = $pdo->prepare($sql);
$st->execute();
$users = $st->fetchAll(PDO::FETCH_ASSOC);

echo "Jumlah user di database: " . count($users) . "\n";
foreach ($users as $user) {
    echo "- ID: " . $user['id'] . ", Name: " . $user['name'] . ", UID: " . $user['uid_hex'] . ", Room: " . $user['room'] . "\n";
}

echo "\n3. Simulasi Scan RFID - UID yang Ada di Database...\n";
$existingUid = '64e72d06'; // Syahrul Anam
echo "UID yang di-scan: $existingUid\n";

// Simulasi data yang dikirim dari ESP32
$deviceId = 'DEVICE-01';
$nonce = 'test123';
$ts = date('Y-m-d\TH:i:sP'); // Current time
$events = [
    [
        'uid' => $existingUid,
        'ts' => $ts
    ]
];

$eventsJson = json_encode($events, JSON_UNESCAPED_SLASHES);
$message = $deviceId . '|' . $ts . '|' . $nonce . '|' . $eventsJson;

// Get device secret
$stmt = $pdo->prepare('SELECT device_secret FROM devices WHERE id = ?');
$stmt->execute([$deviceId]);
$device = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$device) {
    die("Device not found in database. Please register the device first.\n");
}
$deviceSecret = $device['device_secret'];
$hmac = hash_hmac('sha256', $message, $deviceSecret);

$data = [
    'device_id' => $deviceId,
    'nonce' => $nonce,
    'ts' => $ts,
    'hmac' => $hmac,
    'events' => $events
];

echo "Data yang dikirim: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";

// Simulasi API call
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/attendance/web/api/ingest.php");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    $result = json_decode($response, true);
    if ($result && $result['ok']) {
        echo "✓ Scan berhasil! Data tersimpan: " . $result['saved'] . " event\n";
    } else {
        echo "✗ Scan gagal: " . ($result['error'] ?? 'Unknown error') . "\n";
    }
} else {
    echo "✗ HTTP Error: $httpCode\n";
}

echo "\n4. Simulasi Scan RFID - UID yang TIDAK Ada di Database...\n";
$unknownUid = '99unknown99';
echo "UID yang di-scan: $unknownUid\n";

$events = [
    [
        'uid' => $unknownUid,
        'ts' => $ts
    ]
];

$eventsJson = json_encode($events, JSON_UNESCAPED_SLASHES);
$message = $deviceId . '|' . $ts . '|' . $nonce . '|' . $eventsJson;
$hmac = hash_hmac('sha256', $message, $deviceSecret);

$data = [
    'device_id' => $deviceId,
    'nonce' => $nonce,
    'ts' => $ts,
    'hmac' => $hmac,
    'events' => $events
];

echo "Data yang dikirim: " . json_encode($data, JSON_PRETTY_PRINT) . "\n";

// Simulasi API call
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/attendance/web/api/ingest.php");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    $result = json_decode($response, true);
    if ($result && $result['ok']) {
        echo "✓ Scan berhasil! Data tersimpan: " . $result['saved'] . " event\n";
        if (isset($result['errors']) && count($result['errors']) > 0) {
            echo "⚠ Ada error: " . json_encode($result['errors']) . "\n";
        }
    } else {
        echo "✗ Scan gagal: " . ($result['error'] ?? 'Unknown error') . "\n";
    }
} else {
    echo "✗ HTTP Error: $httpCode\n";
}

echo "\n5. Cek Data Attendance Setelah Scan...\n";
$sql = 'SELECT a.id, a.uid_hex, a.ts, a.device_id, a.raw_json, u.name
        FROM attendance a
        LEFT JOIN users u ON a.user_id = u.id
        ORDER BY a.ts DESC
        LIMIT 5';
$st = $pdo->prepare($sql);
$st->execute();
$attendance = $st->fetchAll(PDO::FETCH_ASSOC);

echo "Data attendance terbaru:\n";
foreach ($attendance as $row) {
    echo "- ID: " . $row['id'] . ", UID: " . $row['uid_hex'] . ", Name: " . ($row['name'] ?? 'NULL') . ", TS: " . $row['ts'] . ", Device: " . $row['device_id'] . "\n";
}

echo "\n6. Cek Data User Setelah Scan...\n";
$sql = 'SELECT id, name, uid_hex, room FROM users ORDER BY name';
$st = $pdo->prepare($sql);
$st->execute();
$users = $st->fetchAll(PDO::FETCH_ASSOC);

echo "Jumlah user di database: " . count($users) . "\n";
foreach ($users as $user) {
    echo "- ID: " . $user['id'] . ", Name: " . $user['name'] . ", UID: " . $user['uid_hex'] . ", Room: " . $user['room'] . "\n";
}

echo "\n=== TEST SELESAI ===\n";
?>
