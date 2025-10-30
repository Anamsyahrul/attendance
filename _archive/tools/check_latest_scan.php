<?php
require 'attendance/web/bootstrap.php';
$pdo = pdo();
$stmt = $pdo->query('SELECT ts, uid_hex FROM attendance ORDER BY id DESC LIMIT 1');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
    echo 'Latest scan: ' . $row['ts'] . ' UID: ' . $row['uid_hex'] . PHP_EOL;
} else {
    echo 'No scans found.' . PHP_EOL;
}
?>
