<?php
require 'attendance/web/bootstrap.php';
$pdo = pdo();
$stmt = $pdo->prepare('INSERT INTO devices (id, name, device_secret, is_active) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE device_secret = VALUES(device_secret), is_active = VALUES(is_active)');
$stmt->execute(['DEVICE-01', 'ESP32 Device', 'anamganteng123']);
echo 'Device registered.';
