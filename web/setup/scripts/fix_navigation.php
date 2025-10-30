<?php
// Skrip perbaikan navigasi untuk halaman public lawas
$pages = [
    'dashboard.php',
    'reports.php',
    'users.php',
    'devices.php',
    'settings.php',
    'backup.php',
    'restore.php',
    'docs.php',
];

foreach ($pages as $page) {
    $file = __DIR__ . '/../../public/' . $page;
    if (!file_exists($file)) {
        continue;
    }

    $content = file_get_contents($file);

    // Tambahkan include _nav.php setelah <body> jika belum ada
    if (strpos($content, '<body>') !== false && strpos($content, '_nav.php') === false) {
        $content = str_replace('<body>', '<body><?php include __DIR__ . \'/_nav.php\'; ?>', $content);
        file_put_contents($file, $content);
        echo "Fixed navigation in $page<br>";
    }

    // Tambahkan Bootstrap JS di akhir jika belum ada
    if (strpos($content, 'bootstrap.bundle.min.js') === false && strpos($content, '</body>') !== false) {
        $content = str_replace('</body>', '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script></body>', $content);
        file_put_contents($file, $content);
        echo "Added Bootstrap JS to $page<br>";
    }
}

echo "Navigation fix completed!";
