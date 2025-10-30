<?php
require_once __DIR__ . '/../bootstrap.php';
require_login();

$pdo = pdo();
$tz = new DateTimeZone(env('APP_TZ', 'Asia/Jakarta'));

$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 50;
$offset = ($page - 1) * $limit;

$actionFilter = trim((string)($_GET['action'] ?? ''));
$adminFilter = trim((string)($_GET['admin'] ?? ''));
$from = trim((string)($_GET['from'] ?? ''));
$to   = trim((string)($_GET['to'] ?? ''));

$where = [];
$params = [];
if ($actionFilter !== '') {
    $where[] = 'action = ?';
    $params[] = $actionFilter;
}
if ($adminFilter !== '') {
    $where[] = 'admin_user = ?';
    $params[] = $adminFilter;
}
if ($from !== '') {
    try {
        $fromDt = new DateTime($from, $tz);
        $where[] = 'created_at >= ?';
        $params[] = $fromDt->format('Y-m-d 00:00:00');
    } catch (Throwable $e) {}
}
if ($to !== '') {
    try {
        $toDt = new DateTime($to, $tz);
        $where[] = 'created_at <= ?';
        $params[] = $toDt->format('Y-m-d 23:59:59');
    } catch (Throwable $e) {}
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM audit_logs $whereSql");
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($totalRows / $limit));

$listStmt = $pdo->prepare("SELECT id, created_at, admin_user, action, entity_type, entity_id, details FROM audit_logs $whereSql ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
$listStmt->execute($params);
$logs = $listStmt->fetchAll(PDO::FETCH_ASSOC);

$distinctActions = $pdo->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
$distinctAdmins  = $pdo->query('SELECT DISTINCT admin_user FROM audit_logs ORDER BY admin_user')->fetchAll(PDO::FETCH_COLUMN);

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Audit Aktivitas</title>
  <script>try{var t=localStorage.getItem('theme');if(t){document.documentElement.setAttribute('data-theme',t);document.documentElement.setAttribute('data-contrast',t==='dark'?'high':'normal');}else{document.documentElement.setAttribute('data-contrast','normal');}}catch(e){}</script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="./assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <?php $school = env('SCHOOL_NAME', 'Attendance'); $logo = trim((string)env('SCHOOL_LOGO','')); ?>
    <a class="navbar-brand d-flex align-items-center gap-2" href="./index.php">
      <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="logo" style="height:28px;border-radius:4px;"/><?php endif; ?>
      <span><?= e($school) ?></span>
    </a>
    <ul class="navbar-nav ms-auto">
      <li class="nav-item"><a class="nav-link" data-nav="dashboard" href="./index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
      <li class="nav-item"><a class="nav-link" data-nav="register" href="./register.php"><i class="bi bi-person-plus me-1"></i>Daftar Kartu</a></li>
      <li class="nav-item"><a class="nav-link" data-nav="users" href="./users.php"><i class="bi bi-people me-1"></i>Siswa</a></li>
      <li class="nav-item"><a class="nav-link" data-nav="rooms" href="./rooms.php"><i class="bi bi-building me-1"></i>Kelas</a></li>
      <li class="nav-item"><a class="nav-link" data-nav="settings" href="./settings.php"><i class="bi bi-gear me-1"></i>Pengaturan</a></li>
      <li class="nav-item"><a class="nav-link" data-nav="audit" href="./audit.php"><i class="bi bi-clipboard-data me-1"></i>Audit</a></li>
      <li class="nav-item ms-2">
        <button id="themeToggle" class="btn btn-sm btn-outline-light" type="button"><i class="bi bi-moon-stars me-1"></i><span>Gelap</span></button>
      </li>
      <li class="nav-item ms-2">
        <a class="btn btn-sm btn-outline-warning" href="./logout.php"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
      </li>
    </ul>
  </div>
</nav>
<div class="container">
  <h3 class="mb-3">Log Aktivitas Admin</h3>
  <form class="row row-cols-auto g-2 align-items-end mb-3 filters flex-nowrap" method="get">
    <div class="col-auto">
      <label class="form-label">Aksi</label>
      <select class="form-select" name="action">
        <option value="">Semua</option>
        <?php foreach ($distinctActions as $act): ?>
          <option value="<?= e($act) ?>" <?= $actionFilter===$act?'selected':'' ?>><?= e($act) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto">
      <label class="form-label">Admin</label>
      <select class="form-select" name="admin">
        <option value="">Semua</option>
        <?php foreach ($distinctAdmins as $adm): ?>
          <option value="<?= e($adm) ?>" <?= $adminFilter===$adm?'selected':'' ?>><?= e($adm) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-auto">
      <label class="form-label">Dari</label>
      <input type="date" class="form-control" name="from" value="<?= e($from) ?>">
    </div>
    <div class="col-auto">
      <label class="form-label">Sampai</label>
      <input type="date" class="form-control" name="to" value="<?= e($to) ?>">
    </div>
    <div class="col-auto">
      <button class="btn btn-primary" type="submit"><i class="bi bi-funnel me-1"></i>Terapkan</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>Waktu</th>
          <th>Admin</th>
          <th>Aksi</th>
          <th>Entity</th>
          <th>Detail</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$logs): ?>
        <tr><td colspan="5" class="text-center text-muted">Belum ada aktivitas.</td></tr>
      <?php else: ?>
        <?php foreach ($logs as $log): ?>
        <?php
          $created = new DateTime($log['created_at'], $tz);
          $detailText = $log['details'];
          if ($detailText) {
              $decoded = json_decode($detailText, true);
              if (json_last_error() === JSON_ERROR_NONE) {
                  $detailText = '<pre class="mb-0 small">' . e(json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) . '</pre>';
              } else {
                  $detailText = e($detailText);
              }
          } else {
              $detailText = '<span class="text-muted">-</span>';
          }
        ?>
        <tr>
          <td><?= e($created->format('d M Y H:i:s')) ?></td>
          <td><?= e($log['admin_user']) ?></td>
          <td><span class="badge bg-secondary"><?= e($log['action']) ?></span></td>
          <td><?= e($log['entity_type']) ?><?= $log['entity_id'] ? ' #'.(int)$log['entity_id'] : '' ?></td>
          <td><?= $detailText ?></td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <nav>
    <ul class="pagination">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <?php $qs = $_GET; $qs['page'] = $p; ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
          <a class="page-link" href="?<?= http_build_query($qs) ?>"><?= $p ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<script type="module">
  import { initTheme, initThemeToggle, initContrast, setActiveNav } from './assets/app.js';
  initTheme(); initThemeToggle();
  initContrast();
  setActiveNav('audit');
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
