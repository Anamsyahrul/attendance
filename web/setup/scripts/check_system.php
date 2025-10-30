<?php
require __DIR__ . '/../../bootstrap.php';

echo "<h3>System Health Check</h3>";

try {
    $pdo = pdo();

    // 1. Cek koneksi database
    echo "✓ Database connection OK<br>";

    // 2. Cek tabel yang ada
    $tables = ['users', 'devices', 'kehadiran', 'notifications', 'audit_logs', 'system_settings'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✓ Table $table exists<br>";
        } else {
            echo "✗ Table $table missing<br>";
        }
    }

    // 3. Cek admin user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND role = ?');
    $stmt->execute(['admin', 'admin']);
    $admin = $stmt->fetch();
    if ($admin) {
        echo "✓ Admin user exists<br>";
    } else {
        echo "✗ Admin user missing<br>";
    }

    // 4. Cek settings
    $stmt = $pdo->query('SELECT COUNT(*) FROM system_settings');
    $count = $stmt->fetchColumn();
    echo "✓ System settings: $count records<br>";

    // 5. Cek file permissions
    $files = [
        'config.php',
        'bootstrap.php',
        'error.log',
        'public/login.php',
        'public/dashboard.php',
        'api/ingest.php',
    ];
    foreach ($files as $file) {
        $path = realpath(__DIR__ . '/../../' . $file);
        if ($path && file_exists($path)) {
            echo "✓ File $file exists<br>";
        } else {
            echo "✗ File $file missing<br>";
        }
    }

    // 6. Test session
    session_start();
    if (isset($_SESSION['user_id'])) {
        echo "✓ Session active for user ID: " . $_SESSION['user_id'] . "<br>";
    } else {
        echo "ℹ No active session<br>";
    }

    // 7. Test HMAC function
    $testSecret = 'test';
    $testMessage = 'hello';
    $testHmac = hash_hmac('sha256', $testMessage, $testSecret);
    if (strlen($testHmac) === 64) {
        echo "✓ HMAC function working<br>";
    } else {
        echo "✗ HMAC function broken<br>";
    }

    echo "<br><strong>System Status:</strong> ";
    if ($admin && $count > 0) {
        echo "<span style='color: green;'>HEALTHY</span><br>";
        echo "<a href='/kehadiran/web/public/login.php'>Go to Login</a>";
    } else {
        echo "<span style='color: red;'>NEEDS SETUP</span><br>";
        echo "<a href='/kehadiran/web/install_working.php'>Run Installer</a>";
    }
} catch (Throwable $e) {
    echo "<span style='color: red;'>ERROR:</span> " . $e->getMessage();
}
