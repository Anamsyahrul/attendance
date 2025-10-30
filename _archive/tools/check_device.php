<?php
require 'attendance/web/bootstrap.php';
$pdo = pdo();
$stmt = $pdo->prepare('SELECT id, device_secret, is_active FROM devices WHERE id = ?');
$stmt->execute(['DEVICE-01']);
$d = $stmt->fetch(PDO::FETCH_ASSOC);
var_dump($d);
?>
