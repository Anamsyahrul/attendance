<?php
require 'attendance/web/bootstrap.php';

$result = simpan_konfigurasi(['SCHOOL_START' => '08:00', 'SCHOOL_END' => '16:00']);
echo $result ? 'Success' : 'Failed';

if ($result) {
    $start = env('SCHOOL_START');
    $end = env('SCHOOL_END');
    echo "\nSCHOOL_START: $start\n";
    echo "SCHOOL_END: $end\n";
}
