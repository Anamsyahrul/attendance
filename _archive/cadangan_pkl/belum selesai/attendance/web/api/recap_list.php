<?php
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json');

try {
    $pdo = pdo();
    $tz = new DateTimeZone(env('APP_TZ', 'Asia/Jakarta'));
    $date = $_GET['date'] ?? (new DateTime('today', $tz))->format('Y-m-d');
    $room = trim((string)($_GET['room'] ?? ''));
    $q    = trim((string)($_GET['q'] ?? ''));
    $sf   = strtolower(trim((string)($_GET['sf'] ?? ''))); // hadir|terlambat|tidak_hadir

    $start = new DateTime($date, $tz);
    $end   = (clone $start)->modify('+1 day');
    $schoolStart = env('SCHOOL_START', '07:15');
    $schoolEnd   = env('SCHOOL_END', '15:00');
    $requireCheckout = (bool) env('REQUIRE_CHECKOUT', false);

    $lateAt = DateTime::createFromFormat('Y-m-d H:i', $start->format('Y-m-d') . ' ' . $schoolStart, $tz);
    $endAt  = DateTime::createFromFormat('Y-m-d H:i', $start->format('Y-m-d') . ' ' . $schoolEnd, $tz);

    if ($room !== '') {
        $sql = 'SELECT u.id, u.name, u.uid_hex, u.room, MIN(a.ts) AS first_ts, MAX(a.ts) AS last_ts
                FROM users u
                LEFT JOIN attendance a ON a.uid_hex = u.uid_hex AND a.ts >= ? AND a.ts < ?
                WHERE u.room = ?
                GROUP BY u.id, u.name, u.uid_hex, u.room
                ORDER BY u.name';
        $st = $pdo->prepare($sql);
        $st->execute([$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s'), $room]);
    } else {
        $sql = 'SELECT u.id, u.name, u.uid_hex, u.room, MIN(a.ts) AS first_ts, MAX(a.ts) AS last_ts
                FROM users u
                LEFT JOIN attendance a ON a.uid_hex = u.uid_hex AND a.ts >= ? AND a.ts < ?
                GROUP BY u.id, u.name, u.uid_hex, u.room
                ORDER BY u.room, u.name';
        $st = $pdo->prepare($sql);
        $st->execute([$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s')]);
    }

    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    // Overrides map
    $ovMap = [];
    try {
        $ovq = $pdo->prepare('SELECT uid_hex, raw_json FROM attendance WHERE ts >= ? AND ts < ? AND raw_json IS NOT NULL');
        $ovq->execute([$start->format('Y-m-d H:i:s'), $end->format('Y-m-d H:i:s')]);
        while ($ov = $ovq->fetch(PDO::FETCH_ASSOC)) {
            $js = @json_decode($ov['raw_json'], true);
            if (is_array($js) && ($js['type'] ?? '') === 'override') {
                $stat = strtolower((string)($js['status'] ?? ''));
                if (in_array($stat, ['late','absent','bolos'], true)) $ovMap[strtolower($ov['uid_hex'])] = $stat;
            }
        }
    } catch (Throwable $e) {}

    $today = new DateTime('today', $tz);
    $isPastDay = ($start < $today);

    $outRows = [];
    foreach ($rows as $r) {
        $statusMasuk = 'Tidak Hadir';
        $statusPulang = '';
        if (!empty($r['first_ts'])) {
            $firstDt = new DateTime($r['first_ts'], $tz);
            $statusMasuk = ($firstDt > $lateAt) ? 'Terlambat' : 'Hadir';
            if (!empty($r['last_ts'])) {
                $statusPulang = 'Pulang';
            } else {
                if ($isPastDay) {
                    $statusPulang = 'Bolos';
                } else {
                    $now = new DateTime('now', $tz);
                    $cut21 = DateTime::createFromFormat('Y-m-d H:i', $start->format('Y-m-d') . ' 21:00', $tz);
                    if ($now > $cut21 && !is_holiday($start)) {
                        $statusPulang = 'Bolos';
                    } else if ($requireCheckout) {
                        if ($now > $endAt && !is_holiday($start)) $statusPulang = 'Bolos';
                        else $statusPulang = 'Belum Pulang';
                    } else {
                        $statusPulang = 'Belum Pulang';
                    }
                }
            }
        }
        $ov = $ovMap[strtolower($r['uid_hex'])] ?? '';
        if ($ov === 'absent') { $statusMasuk = 'Tidak Hadir'; $statusPulang = ''; }
        elseif ($ov === 'bolos') { if ($statusMasuk !== 'Tidak Hadir') $statusPulang = 'Bolos'; }
        elseif ($ov === 'late') { if ($statusMasuk !== 'Tidak Hadir') $statusMasuk = 'Terlambat'; }

        // search filter
        if ($q !== '') {
            $qLower = mb_strtolower($q, 'UTF-8');
            $nm = mb_strtolower($r['name'] ?? '', 'UTF-8');
            $uid = mb_strtolower($r['uid_hex'] ?? '', 'UTF-8');
            if (strpos($nm, $qLower) === false && strpos($uid, $qLower) === false) continue;
        }
        // status filter
        if ($sf === 'hadir' && $statusMasuk !== 'Hadir') continue;
        if ($sf === 'terlambat' && $statusMasuk !== 'Terlambat') continue;
        if ($sf === 'tidak_hadir' && $statusMasuk !== 'Tidak Hadir') continue;

        $outRows[] = [
            'name' => $r['name'],
            'uid_hex' => $r['uid_hex'],
            'room' => $r['room'],
            'masuk_status' => $statusMasuk,
            'pulang_status' => $statusPulang,
            'first_ts' => $r['first_ts'],
            'last_ts' => $r['last_ts'],
        ];
    }

    echo json_encode([
        'ok' => true,
        'date' => $start->format('Y-m-d'),
        'room' => $room,
        'count' => count($outRows),
        'rows' => $outRows,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false,'error'=>$e->getMessage()]);
}

