<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../lib/fpdf.php';

if (ob_get_length()) {
    ob_end_clean();
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="panduan_setup_kehadiran.pdf"');
header('Cache-Control: no-store, no-cache, must-revalidate');

$pdf = new FPDF();
$pdf->SetTitle('Panduan Instalasi Sistem Kehadiran');
$pdf->SetAuthor(env('SCHOOL_NAME', 'Sistem Kehadiran'));
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Panduan Instalasi Sistem Kehadiran SMA Peradaban Bumiayu'), 0, 1, 'C');
$pdf->Ln(4);

$pdf->SetFont('Arial', '', 11);
$intro = [
    'Dokumen ini memandu langkah demi langkah mulai dari perakitan perangkat keras, konfigurasi firmware ESP32, hingga integrasi dengan server Laragon dan dashboard web.',
    'Ikuti urutan langkah agar alat langsung siap pakai bahkan untuk pemula.',
];
foreach ($intro as $line) {
    $pdf->MultiCell(0, 6, utf8_decode($line));
}
$pdf->Ln(3);

function addSection(FPDF $pdf, string $title, array $lines): void {
    $pdf->SetFont('Arial', 'B', 13);
    $pdf->MultiCell(0, 7, utf8_decode($title));
    $pdf->Ln(1);
    $pdf->SetFont('Arial', '', 11);
    foreach ($lines as $line) {
        if ($line === '') {
            $pdf->Ln(2);
            continue;
        }
        $pdf->MultiCell(0, 6, utf8_decode($line));
    }
    $pdf->Ln(2);
}

addSection($pdf, '1. Persiapan Awal', [
    '1) Unboxing: pastikan semua komponen ada — ESP32 DevKit, modul RFID RC522, modul microSD, kartu MIFARE 5 pcs, buzzer, LED merah/hijau, resistor 220Ω (2 buah), kabel jumper, breadboard, OLED 0.96" I2C, dan RTC DS3231.',
    '2) Siapkan kabel USB data (bukan hanya charger) untuk ESP32 dan komputer Windows dengan Laragon terpasang.',
    '3) Unduh dan instal Arduino IDE (versi terbaru) jika belum ada. Buka, lalu di menu File → Preferences, tambahkan "https://espressif.github.io/arduino-esp32/package_esp32_index.json" ke Additional Boards Manager URLs.',
    '4) Buka Tools → Board → Boards Manager, cari "esp32" oleh Espressif Systems dan klik Install. Pastikan versi minimal 2.0.11.',
    '5) Pasang library Arduino berikut (Tools → Manage Libraries): "MFRC522" oleh GithubCommunity, "ArduinoJson" oleh Benoît Blanchon, "Adafruit SSD1306", "Adafruit GFX Library", dan "RTClib" oleh Adafruit.',
]);

addSection($pdf, '2. Perakitan Hardware di Breadboard', [
    'Ikuti sambungan kabel berikut. Gunakan warna kabel berbeda agar mudah dilacak. Pastikan ESP32 dalam keadaan belum diberi daya saat merangkai.',
]);

$wiring = [
    ['RC522 SDA (SS)', 'GPIO 5 (VSPI CS)'],
    ['RC522 SCK', 'GPIO 18 (VSPI SCK)'],
    ['RC522 MOSI', 'GPIO 23 (VSPI MOSI)'],
    ['RC522 MISO', 'GPIO 19 (VSPI MISO)'],
    ['RC522 RST', 'GPIO 4'],
    ['RC522 3.3V', '3V3 ESP32'],
    ['RC522 GND', 'GND ESP32'],
    ['microSD CS', 'GPIO 15'],
    ['microSD SCK', 'GPIO 18 (paralel RC522)'],
    ['microSD MOSI', 'GPIO 23 (paralel RC522)'],
    ['microSD MISO', 'GPIO 19 (paralel RC522)'],
    ['microSD VCC', '3V3 ESP32'],
    ['microSD GND', 'GND ESP32'],
    ['OLED VCC', '3V3 ESP32'],
    ['OLED GND', 'GND ESP32'],
    ['OLED SDA', 'GPIO 21'],
    ['OLED SCL', 'GPIO 22'],
    ['RTC VCC', '3V3 ESP32'],
    ['RTC GND', 'GND ESP32'],
    ['RTC SDA', 'GPIO 21 (paralel OLED)'],
    ['RTC SCL', 'GPIO 22 (paralel OLED)'],
    ['LED Hijau (+)', 'GPIO 12 via resistor 220Ω ke LED, kaki lain ke GND'],
    ['LED Merah (+)', 'GPIO 14 via resistor 220Ω ke LED, kaki lain ke GND'],
    ['Buzzer +', 'GPIO 27 (buzzer minus ke GND)'],
];

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(90, 7, utf8_decode('Komponen'), 1, 0, 'L', true);
$pdf->Cell(90, 7, utf8_decode('Sambungan ke ESP32'), 1, 1, 'L', true);
$pdf->SetFont('Arial', '', 10);
foreach ($wiring as $row) {
    $pdf->Cell(90, 6, utf8_decode($row[0]), 1);
    $pdf->Cell(90, 6, utf8_decode($row[1]), 1, 1);
}
$pdf->Ln(3);
$pdf->SetFont('Arial', '', 11);
$pdf->MultiCell(0, 6, utf8_decode('Setelah terpasang, periksa ulang tidak ada kabel longgar atau bertumpuk yang dapat menyebabkan short.')); 
$pdf->Ln(3);

addSection($pdf, '3. Menyiapkan MicroSD', [
    '1) Format microSD ke FAT32 lewat Windows Explorer (klik kanan → Format).',
    '2) Buat folder "ATTENDANCE" (opsional) lalu salin file awal jika diperlukan. Firmware otomatis membuat file /attendance_log.csv dan /events_queue.jsonl.',
    '3) (Opsional) buat file students.csv dengan format "uid_hex,nama,kelas" untuk preload data siswa, kemudian letakkan di root microSD.',
]);

addSection($pdf, '4. Mengisi Firmware ke ESP32', [
    '1) Sambungkan ESP32 ke komputer menggunakan kabel USB data.',
    '2) Buka folder firmware/attendance_esp32 di Arduino IDE, muat file attendance_esp32.ino.',
    '3) Edit file config.h untuk menyesuaikan WIFI_SSID, WIFI_PASS, DEVICE_ID, DEVICE_SECRET, dan API_BASE (mis. http://192.168.1.10/attendance/api).',
    '4) Pilih Tools → Board → ESP32 Dev Module. Pastikan port COM yang benar dipilih.',
    '5) Klik Upload. Tunggu hingga status "Done uploading". Jika gagal, tekan tombol BOOT di ESP32 saat upload dimulai.',
    '6) Setelah upload selesai, cabut microSD, masukkan ke modul, lalu pasang kembali ke ESP32.',
]);

addSection($pdf, '5. Konfigurasi Laragon/XAMPP', [
    '1) Pastikan Laragon sudah berjalan (Apache & MySQL aktif). Jika belum, klik Start All.',
    '2) Buka Terminal Laragon, jalankan perintah:
       mysql -u root -p
       (tekan Enter bila tanpa password) lalu buat database:
       CREATE DATABASE attendance CHARACTER SET utf8mb4;
       USE attendance;
       SOURCE C:/laragon/www/attendance/web/sql/schema.sql;
       SOURCE C:/laragon/www/attendance/web/sql/seed.sql;',
    '3) Salin file web/.env.sample.php menjadi web/.env.php lalu isi parameter DB_HOST (default 127.0.0.1), DB_NAME (attendance), DB_USER (root), DB_PASS (kosong jika default), APP_TZ=Asia/Jakarta, dan DEVICE_SECRET sesuai yang digunakan di firmware.',
    '4) Pastikan folder attendance berada di C:\laragon\www agar dapat diakses melalui http://localhost/attendance/public/.',
]);

addSection($pdf, '6. Menjalankan Dashboard', [
    '1) Buka browser ke http://localhost/attendance/public/.',
    '2) Masuk ke menu Pengaturan untuk menyesuaikan nama sekolah, jam hadir/pulang, dan informasi kontak.',
    '3) Buka menu Daftar Kartu. Saat halaman ini aktif, perangkat otomatis masuk Mode Pendaftaran; scan kartu baru untuk mengisi UID secara otomatis, lalu isi nama & kelas.',
    '4) Setelah siswa terdaftar, kembali ke Dashboard untuk melihat log realtime. Aktifkan Muat Otomatis untuk memonitor scan terbaru.',
]);

addSection($pdf, '7. Sinkronisasi & Cara Kerja Offline-First', [
    '• Setiap scan disimpan di microSD (attendance_log.csv) dan antrian events_queue.jsonl.',
    '• Saat Wi-Fi tersedia, ESP32 mengirim batch JSON ke API ingest.php dengan HMAC. Data yang sukses akan dihapus dari antrian.',
    '• Bila server mati, data tetap aman di microSD. Saat koneksi pulih, firmware otomatis mengirim ulang.',
]);

addSection($pdf, '8. Pengujian Akhir', [
    '1) Scan kartu yang belum terdaftar. Alarm bunyi berbeda (gagal). Lihat menu Daftar Kartu untuk UID tak dikenal.',
    '2) Daftarkan kartu tersebut. Scan ulang, pastikan LED hijau menyala dan bunyi sukses.',
    '3) Cek Dashboard → Log Mentah memastikan entri muncul, dan Rekap harian menandai siswa Hadir/Terlambat.',
    '4) Matikan Wi-Fi ESP32 (ganti password salah), lakukan beberapa scan, lalu hidupkan lagi. Pastikan log tunggakan terkirim dan hilang dari antrian.',
]);

addSection($pdf, '9. Troubleshooting Singkat', [
    '• RFID tidak terbaca: cek kabel SDA & RST, pastikan kartu MIFARE 13.56 MHz, dan beri jarak 1–2 cm.',
    '• microSD gagal mount: pastikan level logika 3.3V, gunakan kartu ≤16GB, dan format ulang FAT32.',
    '• Tidak bisa konek Wi-Fi: cek SSID/PASSWORD di config.h dan kekuatan sinyal.',
    '• API menolak (401): DEVICE_SECRET di firmware harus sama dengan yang tersimpan di tabel devices dan .env.php.',
    '• Waktu salah: pastikan RTC DS3231 sudah mendapat listrik; saat pertama kali, firmware mengatur ulang ke waktu kompilasi, jadi buka menu Settings untuk sinkronisasi manual jika perlu.',
]);

$pdf->AddPage();
addSection($pdf, 'Lampiran A - Workflow Harian Operator', [
    '1) Nyalakan ESP32 (otomatis menjalankan firmware, OLED menampilkan jam & status Wi-Fi).',
    '2) Pastikan LED hijau berkedip singkat tanda boot sukses.',
    '3) Minta siswa menempelkan kartu di dekat antena RC522. Dengarkan bunyi buzzer sukses.',
    '4) Pantau Dashboard untuk memastikan nama muncul. Jika ada siswa baru, buka menu Daftar Kartu sambil scan kartu mereka.',
    '5) Di akhir hari, cek Rekap untuk memastikan status pulang. Jika ada siswa belum scan pulang sampai jam 21:00, status otomatis menjadi Bolos.',
    '6) Gunakan tombol Ekspor PDF atau CSV untuk laporan guru BK atau wali kelas.',
]);

$pdf->Output('I', 'panduan_setup_kehadiran.pdf');
exit;
