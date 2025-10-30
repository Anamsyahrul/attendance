<?php
session_start();
$config = require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/core/Database.php';
$db = new Database($config['db']);

$stmt = $db->pdo()->query("SELECT entry_date, SUM(hours) h FROM timesheets WHERE entry_date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) GROUP BY entry_date ORDER BY entry_date");
$labels = [];
$data = [];
foreach ($stmt as $row) {
$labels[] = $row['entry_date'];
$data[] = (float)$row['h'];
}
header('Content-Type: application/json');
echo json_encode(['labels'=>$labels,'data'=>$data]);