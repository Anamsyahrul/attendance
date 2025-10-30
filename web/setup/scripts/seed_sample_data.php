<?php
require __DIR__ . '/../../bootstrap.php';

try {
    $pdo = pdo();

    // Sample students
    $students = [
        ['Ahmad Fauzi', 'Ahmad Fauzi', 'A1B2C3D4', 'X IPA 1'],
        ['Siti Nurhaliza', 'Siti Nurhaliza', 'B2C3D4E5', 'X IPA 1'],
        ['Budi Santoso', 'Budi Santoso', 'C3D4E5F6', 'X IPA 2'],
        ['Dewi Sartika', 'Dewi Sartika', 'D4E5F6G7', 'X IPA 2'],
        ['Eko Prasetyo', 'Eko Prasetyo', 'E5F6G7H8', 'XI IPA 1'],
        ['Fatimah Azzahra', 'Fatimah Azzahra', 'F6G7H8I9', 'XI IPA 1'],
        ['Gunawan Wijaya', 'Gunawan Wijaya', 'G7H8I9J0', 'XI IPA 2'],
        ['Hani Putri', 'Hani Putri', 'H8I9J0K1', 'XI IPA 2'],
        ['Indra Kurniawan', 'Indra Kurniawan', 'I9J0K1L2', 'XII IPA 1'],
        ['Jihan Maharani', 'Jihan Maharani', 'J0K1L2M3', 'XII IPA 1'],
    ];

    $stmt = $pdo->prepare('INSERT IGNORE INTO users(name, username, password, role, kelas, uid_hex, is_active) VALUES(?,?,?,?,?,?,?)');
    foreach ($students as $student) {
        $stmt->execute([
            $student[0],
            $student[1],
            password_hash('siswa123', PASSWORD_BCRYPT),
            'student',
            $student[3],
            $student[2],
            1,
        ]);
    }
    echo "✓ Sample students created<br>";

    // Sample teachers
    $teachers = [
        ['Dr. Muhammad Ali', 'Dr. Muhammad Ali', 'guru123', 'X IPA 1'],
        ['Dra. Sarah Wijaya', 'Dra. Sarah Wijaya', 'guru123', 'X IPA 2'],
        ['Prof. Bambang Hartono', 'Prof. Bambang Hartono', 'guru123', 'XI IPA 1'],
        ['Drs. Lisa Sari', 'Drs. Lisa Sari', 'guru123', 'XI IPA 2'],
    ];

    foreach ($teachers as $teacher) {
        $stmt->execute([
            $teacher[0],
            $teacher[1],
            password_hash($teacher[2], PASSWORD_BCRYPT),
            'teacher',
            $teacher[3],
            null,
            1,
        ]);
    }
    echo "✓ Sample teachers created<br>";

    // Sample device
    $stmt = $pdo->prepare('INSERT IGNORE INTO devices(id, name, device_secret, is_active) VALUES(?,?,?,?)');
    $stmt->execute(['esp32-01', 'Perangkat Pintu Utama', 'esp32-secret-key-2025', 1]);
    echo "✓ Sample device created<br>";

    // Sample holiday
    $holidays = [
        ['2025-01-01', 'Tahun Baru'],
        ['2025-03-11', 'Hari Nyepi'],
        ['2025-04-18', 'Jumat Agung'],
        ['2025-05-01', 'Hari Buruh'],
        ['2025-05-29', 'Hari Raya Waisak'],
        ['2025-06-01', 'Hari Lahir Pancasila'],
        ['2025-08-17', 'Hari Kemerdekaan RI'],
    ];

    $stmt = $pdo->prepare('INSERT IGNORE INTO holiday_calendar(holiday_date, title) VALUES(?,?)');
    foreach ($holidays as $holiday) {
        $stmt->execute($holiday);
    }
    echo "✓ Sample holidays created<br>";

    echo "<br><strong>Sample data berhasil dibuat!</strong><br>";
    echo "Login sebagai:<br>";
    echo "- Admin: Administrator/admin<br>";
    echo "- Guru: Dr. Muhammad Ali/guru123<br>";
    echo "- Siswa: Ahmad Fauzi/siswa123<br>";
    echo "<br><a href='/kehadiran/web/public/login.php'>Login Sekarang</a>";
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage();
}
