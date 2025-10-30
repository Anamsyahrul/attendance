<?php
require_once __DIR__ . '/config.php';

try {
    $config = require __DIR__ . '/config.php';
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
} catch (PDOException $e) {
    die("Error database: " . htmlspecialchars($e->getMessage()));
}

$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';
$whereClause = '';
$params = [];

if ($start && $end) {
    $whereClause = "WHERE created_at BETWEEN :start AND :end";
    $params[':start'] = $start . ' 00:00:00';
    $params[':end']   = $end   . ' 23:59:59';
}

try {
    $sql = "SELECT * FROM telemetry $whereClause ORDER BY created_at DESC LIMIT 50";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll();
    $dataForChart = array_reverse($data);
} catch (PDOException $e) {
    die("Error query: " . htmlspecialchars($e->getMessage()));
}

$stats = [
    'latest_temp'  => !empty($data) ? round($data[0]['suhu_c'], 1) : 'N/A',
    'latest_humid' => !empty($data) ? round($data[0]['lembab_pct'], 1) : 'N/A',
    'total_records' => count($data)
];

$currentStatus = [
    'fan1' => !empty($data) ? $data[0]['fan1'] : 0,
    'fan2' => !empty($data) ? $data[0]['fan2'] : 0,
    'pompa' => !empty($data) ? $data[0]['pompa'] : 0
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌱 Sistem Kontrol Green House</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #0f172a;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu button {
            background: rgba(102, 126, 234, 0.1);
            border: 1px solid rgba(102, 126, 234, 0.3);
            color: #667eea;
            padding: 0.5rem 1.5rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 0.5rem;
        }

        .nav-menu button:hover {
            background: rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin: 2rem 0 3rem 0;
        }

        .header h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.2rem;
            color: #94a3b8;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(102, 126, 234, 0.5);
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .control-panel {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #667eea;
        }

        .control-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .control-btn {
            background: rgba(15, 23, 42, 0.8);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 2rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .control-btn:hover {
            border-color: #667eea;
            transform: translateY(-3px);
        }

        .control-btn.active {
            background: rgba(102, 126, 234, 0.2);
            border-color: #667eea;
            box-shadow: 0 0 30px rgba(102, 126, 234, 0.4);
        }

        .control-btn h3 {
            margin-bottom: 1rem;
            font-size: 1.125rem;
        }

        .toggle-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .toggle {
            width: 70px;
            height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 18px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid rgba(255,255,255,0.2);
        }

        .toggle.on {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.5);
        }

        .toggle::after {
            content: '';
            width: 28px;
            height: 28px;
            background: white;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: left 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .toggle.on::after {
            left: 38px;
        }

        .toggle-label {
            font-weight: 700;
            font-size: 1rem;
            color: #94a3b8;
            transition: color 0.3s;
        }

        .toggle-label.on {
            color: #667eea;
        }

        canvas {
            width: 100%;
            height: 400px;
            border-radius: 16px;
        }

        .notification {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            font-weight: 600;
            display: none;
            z-index: 2000;
            animation: slideIn 0.3s;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .notification.success {
            border-color: rgba(46, 204, 113, 0.5);
        }

        .notification.error {
            border-color: rgba(231, 76, 60, 0.5);
        }

        @keyframes slideIn {
            from { transform: translateX(400px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        thead {
            background: rgba(102, 126, 234, 0.2);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        th {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.75rem;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.05);
        }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }

        .badge.on {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .badge.off {
            background: rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 3000;
            padding: 2rem;
            overflow-y: auto;
        }

        .modal-content {
            background: #1e293b;
            max-width: 1000px;
            margin: 2rem auto;
            border-radius: 24px;
            padding: 2rem;
            border: 1px solid rgba(255,255,255,0.1);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .modal-header h2 {
            font-size: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .close-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s;
        }

        .close-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }

        .modal-body {
            color: #cbd5e1;
            line-height: 1.8;
        }

        .modal-body h3 {
            color: #667eea;
            margin: 1.5rem 0 1rem 0;
            font-size: 1.5rem;
            margin-top: 2rem;
        }

        .modal-body h4 {
            color: #94a3b8;
            margin: 1.5rem 0 0.5rem 0;
            font-size: 1.2rem;
        }

        .modal-body ul, .modal-body ol {
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .modal-body li {
            margin-bottom: 0.5rem;
        }

        .modal-body code {
            background: rgba(15, 23, 42, 0.8);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            color: #f39c12;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .code-block {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 1rem;
            margin: 1rem 0;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            overflow-x: auto;
            white-space: pre-wrap;
        }

        .info-box {
            background: rgba(102, 126, 234, 0.1);
            border-left: 4px solid #667eea;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
        }

        .warn-box {
            background: rgba(243, 156, 18, 0.1);
            border-left: 4px solid #f39c12;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
        }

        .step-box {
            background: rgba(46, 204, 113, 0.1);
            border-left: 4px solid #2ecc71;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 8px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin: 1rem 0;
        }

        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
            .header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-content">
            <div class="logo">🌱 Sistem Kontrol Green House</div>
            <div class="nav-menu">
                <button onclick="openDocs()">📖 Panduan</button>
                <button onclick="location.reload()">🔄 Refresh</button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="header">
            <h1>Monitoring Green House</h1>
            <p>Sistem Kontrol Otomatis & Manual</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🌡️</div>
                <div class="stat-label">Suhu Terkini</div>
                <div class="stat-value"><?= $stats['latest_temp'] ?>°C</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💧</div>
                <div class="stat-label">Kelembapan</div>
                <div class="stat-value"><?= $stats['latest_humid'] ?>%</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-label">Total Data</div>
                <div class="stat-value"><?= $stats['total_records'] ?></div>
            </div>
        </div>

        <div class="control-panel">
            <div class="section-title">🎛️ Kontrol Manual Perangkat</div>
            <div class="control-grid">
                <div class="control-btn <?= $currentStatus['fan1'] ? 'active' : '' ?>" onclick="toggleControl('fan1')">
                    <h3>🌀 Kipas 1</h3>
                    <div class="toggle-container">
                        <div class="toggle <?= $currentStatus['fan1'] ? 'on' : '' ?>" data-device="fan1"></div>
                        <span class="toggle-label <?= $currentStatus['fan1'] ? 'on' : '' ?>"><?= $currentStatus['fan1'] ? 'MENYALA' : 'PADAM' ?></span>
                    </div>
                </div>
                <div class="control-btn <?= $currentStatus['fan2'] ? 'active' : '' ?>" onclick="toggleControl('fan2')">
                    <h3>🌀 Kipas 2</h3>
                    <div class="toggle-container">
                        <div class="toggle <?= $currentStatus['fan2'] ? 'on' : '' ?>" data-device="fan2"></div>
                        <span class="toggle-label <?= $currentStatus['fan2'] ? 'on' : '' ?>"><?= $currentStatus['fan2'] ? 'MENYALA' : 'PADAM' ?></span>
                    </div>
                </div>
                <div class="control-btn <?= $currentStatus['pompa'] ? 'active' : '' ?>" onclick="toggleControl('pompa')">
                    <h3>💧 Pompa Air</h3>
                    <div class="toggle-container">
                        <div class="toggle <?= $currentStatus['pompa'] ? 'on' : '' ?>" data-device="pompa"></div>
                        <span class="toggle-label <?= $currentStatus['pompa'] ? 'on' : '' ?>"><?= $currentStatus['pompa'] ? 'MENYALA' : 'PADAM' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($dataForChart)): ?>
        <div class="control-panel">
            <div class="section-title">📊 Grafik Suhu & Kelembapan</div>
            <canvas id="chart"></canvas>
        </div>
        <?php endif; ?>

        <div class="control-panel">
            <div class="section-title">📋 Data Terbaru (50 Record)</div>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Suhu</th>
                            <th>Lembap</th>
                            <th>Kipas 1</th>
                            <th>Kipas 2</th>
                            <th>Pompa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $row): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i:s', strtotime($row['created_at'])) ?></td>
                            <td><?= $row['suhu_c'] !== null ? number_format($row['suhu_c'], 1) . '°C' : 'N/A' ?></td>
                            <td><?= $row['lembab_pct'] !== null ? number_format($row['lembab_pct'], 1) . '%' : 'N/A' ?></td>
                            <td><span class="badge <?= $row['fan1'] ? 'on' : 'off' ?>"><?= $row['fan1'] ? 'MENYALA' : 'PADAM' ?></span></td>
                            <td><span class="badge <?= $row['fan2'] ? 'on' : 'off' ?>"><?= $row['fan2'] ? 'MENYALA' : 'PADAM' ?></span></td>
                            <td><span class="badge <?= $row['pompa'] ? 'on' : 'off' ?>"><?= $row['pompa'] ? 'MENYALA' : 'PADAM' ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="notification" id="notification"></div>

    <div class="modal" id="docsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📖 Panduan Instalasi Lengkap</h2>
                <button class="close-btn" onclick="closeDocs()">✕ Tutup</button>
            </div>
            <div class="modal-body">

                <div class="info-box">
                    <strong>🌱 Sistem Kontrol Green House Otomatis</strong><br>
                    Sistem monitoring dan kontrol berbasis Arduino UNO dengan dashboard web real-time. Tutorial ini mengasumsikan Anda pemula yang belum pernah setup sistem ini sebelumnya.
                </div>

                <h3>📦 Pembelian Komponen</h3>
                <p>Langkah pertama adalah membeli semua komponen yang dibutuhkan. Semua komponen bisa dibeli di toko elektronik atau marketplace online seperti Tokopedia/Shopee.</p>

                <h4>Daftar Belanja:</h4>
                <ul>
                    <li><strong>Arduino UNO R3</strong> - Mikrokontroler utama (Rp 75.000-100.000)</li>
                    <li><strong>Sensor DHT22</strong> - Suhu & kelembapan (Rp 40.000-50.000)</li>
                    <li><strong>LCD 16x2 dengan modul I2C</strong> - Display (Rp 35.000-40.000)</li>
                    <li><strong>ESP-01 (ESP8266)</strong> - WiFi module (Rp 20.000-30.000)</li>
                    <li><strong>Relay Module 3 Channel</strong> - Saklar elektronik (Rp 35.000-45.000)</li>
                    <li><strong>Kipas DC 5V</strong> - 2 buah (Rp 30.000/unit)</li>
                    <li><strong>Pompa Air DC 5V</strong> - 1 buah (Rp 70.000-90.000)</li>
                    <li><strong>Resistor 10kΩ</strong> - Pull-up sensor (Rp 500)</li>
                    <li><strong>Breadboard & jumper wires</strong> - Konektor (Rp 30.000)</li>
                    <li><strong>Power Supply 5V 2A</strong> - Adaptor untuk kipas/pompa (Rp 50.000)</li>
                    <li><strong>Regulator LM1117 3.3V</strong> - Voltage regulator untuk ESP (Rp 15.000)</li>
                </ul>

                <p><strong>Total estimasi biaya: Rp 450.000 - 550.000</strong></p>

                <h3>💻 Instalasi Software (Komputer)</h3>

                <h4>1. Install Arduino IDE</h4>
                <div class="step-box">
                    <p><strong>Windows:</strong></p>
                    <ul>
                        <li>Download dari <code>arduino.cc/en/software</code></li>
                        <li>Pilih "Windows Installer"</li>
                        <li>Jalankan installer, klik Next sampai selesai</li>
                        <li>Bukalah Arduino IDE</li>
                    </ul>
                    <p><strong>Linux:</strong></p>
                    <div class="code-block">sudo apt update
sudo apt install arduino</div>
                    <p><strong>Mac:</strong></p>
                    <ul>
                        <li>Download dari website Arduino</li>
                        <li>Extract dan drag ke Applications</li>
                    </ul>
                </div>

                <h4>2. Install Library Arduino</h4>
                <p>Di Arduino IDE, buka menu <code>Tools</code> → <code>Manage Libraries</code></p>
                <p>Search dan install library berikut:</p>
                <ul>
                    <li><strong>"DHT sensor library"</strong> by Adafruit</li>
                    <li><strong>"LiquidCrystal_I2C"</strong> by Frank de Brabander</li>
                </ul>
                <p>Sekarang Arduino IDE siap digunakan!</p>

                <h4>3. Install XAMPP (Web Server)</h4>
                <div class="step-box">
                    <p><strong>Windows:</strong></p>
                    <ul>
                        <li>Download XAMPP dari <code>apachefriends.org</code></li>
                        <li>Pilih versi PHP 7.4 atau 8.0</li>
                        <li>Install ke <code>C:\xampp</code></li>
                        <li>Jalankan XAMPP Control Panel</li>
                        <li>Start Apache dan MySQL</li>
                    </ul>
                    <p><strong>Linux:</strong></p>
                    <div class="code-block">sudo apt install apache2 mysql-server php php-mysql
sudo systemctl start apache2
sudo systemctl start mysql</div>
                </div>

                <h3>🗄️ Setup Database</h3>

                <h4>1. Buat Database</h4>
                <p>Buka terminal/command prompt dan jalankan:</p>
                <div class="code-block">mysql -u root -p</div>
                <p>Masukkan password MySQL Anda (default kosong, tekan Enter)</p>
                <p>Setelah masuk ke MySQL, ketik command berikut satu per satu:</p>
                <div class="code-block">CREATE DATABASE greenhouse;
USE greenhouse;
SOURCE database_schema.sql;
SHOW TABLES;</div>
                <p>Anda seharusnya melihat 2 tabel: <code>telemetry</code> dan <code>control_commands</code></p>

                <div class="warn-box">
                    <strong>Penting:</strong> Jika Anda install XAMPP, gunakan password MySQL yang Anda set saat instalasi. Jika lupa, reset password MySQL terlebih dahulu.
                </div>

                <h4>2. Konfigurasi Database</h4>
                <p>Edit file <code>config.php</code> dengan teks editor (Notepad, VSCode, dll):</p>
                <div class="code-block">$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'greenhouse',
    'username' => 'root',
    'password' => 'ISI_PASSWORD_ANDA_DISINI',  // ← Edit baris ini!
    'charset'  => 'utf8mb4'
];</div>
                <p>Ganti <code>'ISI_PASSWORD_ANDA_DISINI'</code> dengan password MySQL Anda. Simpan file.</p>

                <h3>🌐 Deploy File Web</h3>

                <h4>Copy File ke Web Directory</h4>
                <p>Tempatkan semua file PHP ke web server directory:</p>
                <div class="step-box">
                    <p><strong>XAMPP (Windows):</strong></p>
                    <div class="code-block">C:\xampp\htdocs\green_house\</div>
                    <p>Copy seluruh file (config.php, index.php, input.php, dll) ke folder ini</p>

                    <p><strong>LAMP (Linux):</strong></p>
                    <div class="code-block">/var/www/html/green_house/</div>
                    <p>Atau gunakan symlink jika file Anda di tempat lain</p>
                </div>

                <p>Buka browser dan akses: <code>http://localhost/green_house/index.php</code></p>
                <p>Jika muncul dashboard, web server berhasil setup!</p>

                <h3>🔌 Wiring Hardware</h3>

                <h4>1. Persiapkan Arduino</h4>
                <p>Pasangkan Arduino UNO ke komputer via USB cable dan nyalakan lampu LED power</p>

                <h4>2. Hubungkan DHT22</h4>
                <div class="code-block">DHT22 → Arduino
────────────────
VCC   →  5V
GND   →  GND
Data  →  D2</div>
                <p>Tambah resistor 10kΩ dari VCC ke Data untuk pull-up</p>

                <h4>3. Hubungkan LCD I2C</h4>
                <div class="code-block">LCD I2C → Arduino
─────────────────
VCC → 5V
GND → GND
SDA → A4
SCL → A5</div>

                <h4>4. Hubungkan Relay</h4>
                <div class="code-block">Relay Module → Arduino
─────────────────────
VCC → 5V
GND → GND
IN1 → D3  (untuk Kipas 1)
IN2 → D4  (untuk Kipas 2)
IN3 → D5  (untuk Pompa)</div>

                <h4>5. Hubungkan ESP-01 (PENTING!)</h4>
                <div class="warn-box">
                    <strong>⚠️ ESP-01 TIDAK BOLEH DICATU 5V! Bisa rusak permanen!</strong>
                </div>

                <p>Anda HARUS menggunakan regulator 3.3V eksternal:</p>
                <div class="code-block">Regulator LM1117:
Input  → 5V (dari power supply eksternal)
GND    → GND
Output → 3.3V (ke ESP-01 VCC)

ESP-01:
VCC → 3.3V (dari regulator, BUKAN Arduino!)
GND → GND
TX  → D11 (Arduino RX)
RX  → D10 (dari Arduino TX via level shifter)</div>

                <p><strong>Level Shifter untuk RX:</strong> Arduino TX (5V) → resistor 10kΩ → ESP RX → resistor 20kΩ → GND</p>
                <p>Atau beli modul level shifter jadi di marketplace</p>

                <h4>6. Hubungkan Aktuator ke Relay</h4>
                <p>PERHATIKAN: Power supply eksternal HARUS terpisah dari Arduino!</p>
                <div class="code-block">Power Supply 5V:
    [+] 5V
      │
      ├──→ [+] Kipas 1 ──→ [-] Kipas 1 ← Relay NO1 ← Relay COM1
      │
      ├──→ [+] Kipas 2 ──→ [-] Kipas 2 ← Relay NO2 ← Relay COM2
      │
      └──→ [+] Pompa  ──→ [-] Pompa  ← Relay NO3 ← Relay COM3

    [-] GND ──→ GND Arduino ──→ GND semua modul</div>

                <div class="warn-box">
                    JANGAN ambil arus besar dari pin 5V Arduino! Gunakan power supply terpisah untuk kipas & pompa!
                </div>

                <h3>⚡ Upload Sketch Arduino</h3>

                <h4>1. Edit Konfigurasi WiFi</h4>
                <p>Buka file <code>green_house_auto.ino</code> di Arduino IDE</p>
                <p>Cari baris 53-55 dan edit:</p>
                <div class="code-block">const char* WIFI_SSID = "NamaWiFiAnda";       // ← Edit nama WiFi
const char* WIFI_PASS = "PasswordWiFi";     // ← Edit password
const char* WIFI_HOST = "192.168.1.10";      // ← Edit IP server web</div>

                <p><strong>Cara cari IP server:</strong></p>
                <ul>
                    <li>Windows: Buka CMD, ketik <code>ipconfig</code> → lihat IPv4 Address</li>
                    <li>Linux: Buka terminal, ketik <code>ifconfig</code> atau <code>ip addr</code></li>
                    <li>Pastikan komputer & Arduino di jaringan WiFi yang sama!</li>
                </ul>

                <h4>2. Pilih Board & Port</h4>
                <p>Di Arduino IDE:</p>
                <ul>
                    <li><code>Tools</code> → <code>Board</code> → pilih "Arduino Uno"</li>
                    <li><code>Tools</code> → <code>Port</code> → pilih COM port yang muncul</li>
                    <li>Windows: biasanya COM3, COM4, dll</li>
                    <li>Linux: biasanya /dev/ttyUSB0 atau /dev/ttyACM0</li>
                </ul>

                <h4>3. Upload Sketch</h4>
                <p>Klik tombol Upload (↗️) atau tekan <code>Ctrl+U</code></p>
                <p>Tunggu sampai muncul "Done uploading"</p>
                <p>Buka Serial Monitor (Tools → Serial Monitor)</p>
                <p>Set baudrate ke <code>115200</code></p>
                <p>Anda harus melihat:</p>
                <div class="code-block">========================================
Green House Control System v1.0
========================================
Relays initialized (OFF)
LCD initialized
DHT sensor initialized
ESP-01 SoftwareSerial initialized
Setup complete. Starting main loop...
CSV: millis,temp_c,humid_pct,fan1,fan2,pump</div>

                <div class="info-box">
                    <strong>Tips:</strong> Jika upload gagal, cek kabel USB, restart Arduino IDE, atau coba port lain.
                </div>

                <h3>🎯 Cara Kerja Sistem</h3>

                <h4>Kontrol Otomatis:</h4>
                <ul>
                    <li>Sensor DHT22 membaca suhu & kelembapan setiap 2 detik</li>
                    <li>Jika suhu > 30°C → Kedua kipas OTOMATIS menyala</li>
                    <li>Jika kelembapan < 60% → Pompa OTOMATIS menyala</li>
                    <li>Jika sensor gagal 5x berturut-turut → Semua relay padam (fail-safe)</li>
                </ul>

                <h4>Kontrol Manual dari Web:</h4>
                <ol>
                    <li>Buka dashboard di browser</li>
                    <li>Klik toggle switch pada perangkat yang ingin dikontrol</li>
                    <li>Command terkirim ke database</li>
                    <li>Arduino polling command setiap 5 detik</li>
                    <li>Arduino mengeksekusi command & mengubah status relay</li>
                </ol>

                <h4>Data Monitoring:</h4>
                <ul>
                    <li>Arduino kirim data ke web server setiap 10 detik</li>
                    <li>Data tersimpan di database MySQL</li>
                    <li>Dashboard menampilkan 50 data terbaru</li>
                    <li>Grafik update secara real-time</li>
                </ul>

                <h3>🐛 Troubleshooting</h3>

                <h4>LCD Tidak Tampil</h4>
                <ul>
                    <li>Cek wiring I2C (SDA ke A4, SCL ke A5)</li>
                    <li>Cek VCC & GND terhubung ke 5V & GND</li>
                    <li>Edit sketch Arduino: ubah <code>LCD_I2C_ADDR</code> dari <code>0x27</code> ke <code>0x3F</code></li>
                    <li>Cek kontras potentiometer (jika ada)</li>
                </ul>

                <h4>Sensor DHT22 Error/NaN</h4>
                <ul>
                    <li>Cek wiring Data ke pin D2</li>
                    <li>Tambahkan resistor pull-up 10kΩ dari VCC ke Data</li>
                    <li>Cek library DHT sensor terinstall</li>
                    <li>Test dengan DHT11 jika DHT22 bermasalah</li>
                    <li>Kasih jeda minimal 2 detik antar pembacaan</li>
                </ul>

                <h4>ESP-01 Tidak Connect WiFi</h4>
                <ul>
                    <li><strong>PALING PENTING: Cek power supply 3.3V stabil! Minimal 300mA!</strong></li>
                    <li>Cek SSID & password benar (case sensitive!)</li>
                    <li>Cek wiring TX ke D11, RX ke D10</li>
                    <li>Test AT command manual di Serial Monitor: ketik <code>AT+RST</code></li>
                    <li>Pastikan firmware AT command terinstall di ESP-01</li>
                    <li>Cek jarak ke router WiFi tidak terlalu jauh</li>
                </ul>

                <h4>Relay Tidak Berfungsi</h4>
                <ul>
                    <li><strong>Cek relay Anda aktif LOW atau HIGH!</strong></li>
                    <li>Kode ini untuk relay aktif LOW (LED menyala saat pin LOW)</li>
                    <li>Jika berbeda, ubah function <code>activeLowWrite()</code></li>
                    <li>Cek LED relay menyala saat relay aktif</li>
                    <li>Cek wiring NO/NC relay (gunakan NO untuk Normally Open)</li>
                    <li>Cek power supply untuk kipas/pompa</li>
                </ul>

                <h4>Dashboard Tidak Muncul Data</h4>
                <ul>
                    <li>Cek MySQL service running: <code>sudo systemctl status mysql</code></li>
                    <li>Cek <code>config.php</code>: password database benar?</li>
                    <li>Cek permission file: <code>sudo chmod 755 *.php</code></li>
                    <li>Test endpoint manual di browser: <code>http://localhost/green_house/input.php?suhu=25&lembab=60&fan1=0&fan2=0&pompa=0</code></li>
                    <li>Cek error log: <code>tail -f /var/log/apache2/error.log</code></li>
                </ul>

                <h4>Kontrol Manual Tidak Bekerja</h4>
                <ul>
                    <li>Cek Serial Monitor Arduino: muncul "WiFi: Connected!"?</li>
                    <li>Cek polling active: muncul "Command executed: ID=X"?</li>
                    <li>Test endpoint: <code>http://localhost/green_house/get_command.php</code></li>
                    <li>Cek database: ada data di tabel <code>control_commands</code>?</li>
                    <li>Cek IP <code>WIFI_HOST</code> benar & bisa diakses dari Arduino</li>
                </ul>

                <h3>📊 Maintenance</h3>

                <h4>Backup Database</h4>
                <p>Lakukan backup rutin untuk mencegah kehilangan data:</p>
                <div class="code-block">mysqldump -u root -p greenhouse > backup_$(date +%Y%m%d).sql</div>

                <h4>Hapus Data Lama</h4>
                <p>Hapus data lebih dari 30 hari untuk menghemat space:</p>
                <div class="code-block">DELETE FROM telemetry
WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);</div>

                <h3>📞 Dukungan</h3>
                <p>Jika mengalami masalah yang tidak tercantum di atas:</p>
                <ul>
                    <li>Cek Serial Monitor Arduino untuk error message</li>
                    <li>Cek web server error log</li>
                    <li>Test komponen satu per satu</li>
                    <li>Pastikan semua wiring terhubung dengan benar</li>
                    <li>Baca dokumentasi Arduino & ESP8266</li>
                </ul>

                <div class="info-box">
                    <strong>✅ Checklist Final:</strong><br>
                    ☐ Database setup & data masuk<br>
                    ☐ Config.php password benar<br>
                    ☐ Sketch Arduino ter-upload<br>
                    ☐ WiFi connect berhasil<br>
                    ☐ LCD menampilkan data<br>
                    ☐ DHT sensor membaca dengan benar<br>
                    ☐ Relay mengontrol perangkat<br>
                    ☐ Dashboard menampilkan data<br>
                    ☐ Kontrol manual bekerja
                </div>

            </div>
        </div>
    </div>

    <script>
        function toggleControl(device) {
            const btn = event.currentTarget;
            const toggle = btn.querySelector('.toggle');
            const label = btn.querySelector('.toggle-label');
            const isOn = toggle.classList.contains('on');

            toggle.classList.toggle('on');
            label.classList.toggle('on');
            label.textContent = !isOn ? 'MENYALA' : 'PADAM';
            btn.classList.toggle('active');

            const data = {fan1: 0, fan2: 0, pompa: 0};
            data[device] = !isOn ? 1 : 0;

            fetch('control.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(result => {
                showNotification(result.ok ? '✓ Perintah dikirim!' : '✗ Error', result.ok ? 'success' : 'error');
            });
        }

        function showNotification(msg, type) {
            const notif = document.getElementById('notification');
            notif.textContent = msg;
            notif.className = 'notification ' + type;
            notif.style.display = 'block';
            setTimeout(() => notif.style.display = 'none', 3000);
        }

        function openDocs() {
            document.getElementById('docsModal').style.display = 'block';
        }

        function closeDocs() {
            document.getElementById('docsModal').style.display = 'none';
        }

        <?php if (!empty($dataForChart)): ?>
        const data = <?= json_encode($dataForChart) ?>;
        const ctx = document.getElementById('chart').getContext('2d');
        ctx.canvas.width = ctx.canvas.offsetWidth;
        ctx.canvas.height = 400;

        const temps = data.map(d => d.suhu_c).filter(v => v !== null);
        const humids = data.map(d => d.lembab_pct).filter(v => v !== null);
        const allVals = [...temps, ...humids];
        const min = Math.min(...allVals) - 5;
        const max = Math.max(...allVals) + 5;

        const w = ctx.canvas.width;
        const h = ctx.canvas.height;
        const p = 40;

        ctx.clearRect(0, 0, w, h);

        // Grid
        ctx.strokeStyle = 'rgba(255,255,255,0.1)';
        for(let i=0; i<=5; i++) {
            let y = p + (i/5)*(h-2*p);
            ctx.beginPath();
            ctx.moveTo(p, y);
            ctx.lineTo(w-p, y);
            ctx.stroke();
        }

        // Temp line
        ctx.strokeStyle = '#ff6b6b';
        ctx.lineWidth = 3;
        ctx.beginPath();
        temps.forEach((v,i) => {
            let x = p + (i/(temps.length-1||1))*(w-2*p);
            let y = p + (h-2*p) - ((v-min)/(max-min))*(h-2*p);
            if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
        });
        ctx.stroke();

        // Humid line
        ctx.strokeStyle = '#4ecdc4';
        ctx.beginPath();
        humids.forEach((v,i) => {
            let x = p + (i/(humids.length-1||1))*(w-2*p);
            let y = p + (h-2*p) - ((v-min)/(max-min))*(h-2*p);
            if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
        });
        ctx.stroke();

        // Labels
        ctx.fillStyle = '#ff6b6b';
        ctx.font = 'bold 14px sans-serif';
        ctx.fillText('Suhu (°C)', w - 120, 30);
        ctx.fillStyle = '#4ecdc4';
        ctx.fillText('Kelembapan (%)', w - 150, 50);
        <?php endif; ?>
    </script>
</body>
</html>
