<?php
require 'attendance/web/bootstrap.php';

$date = date('Y-m-d'); // Today's date
$room = ''; // All rooms

$url = "http://localhost/attendance/web/api/recap_list.php?date=$date&room=$room";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode\n";
echo "Response: $response\n";

if ($httpCode == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['rows'])) {
        foreach ($data['rows'] as $row) {
            echo "User: " . $row['name'] . ", Status Hadir: " . $row['masuk_status'] . ", Status Pulang: " . $row['pulang_status'] . "\n";
        }
    }
}
