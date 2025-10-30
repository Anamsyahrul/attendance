# 🚀 Panduan Setup Sistem Kontrol Green House

## ⚡ Quick Start

### 1. Setup Database (5 menit)

```bash
# Login ke MySQL
mysql -u root -p

# Jalankan command berikut:
CREATE DATABASE greenhouse;
USE greenhouse;
SOURCE database_schema.sql;
SHOW TABLES;
```

### 2. Konfigurasi Web Server

Edit file `config.php`:

```php
$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'greenhouse',
    'username' => 'root',
    'password' => 'YOUR_PASSWORD_HERE',  // ← Edit ini
    'charset'  => 'utf8mb4'
];
```

### 3. Test Web Dashboard

Buka browser:
```
http://localhost/green_house/index.php
```

### 4. Setup Arduino

Edit `green_house_auto.ino`:

```cpp
const char* WIFI_SSID = "YourSSID";        // ← Edit WiFi Anda
const char* WIFI_PASS = "YourPassword";     // ← Edit password
const char* WIFI_HOST = "192.168.1.10";     // ← IP server web
```

### 5. Test Manual Control

1. Buka dashboard: `http://localhost/green_house/index.php`
2. Klik toggle switch untuk **Kipas 1**, **Kipas 2**, atau **Pompa**
3. Cek Serial Monitor Arduino - harus muncul: `Command executed: ID=1`

---

## 📋 Testing Checklist

### Web Database ✅
- [ ] Import `database_schema.sql` berhasil
- [ ] Tabel `telemetry` dan `control_commands` ada
- [ ] `config.php` password sudah benar
- [ ] Dashboard bisa dibuka tanpa error

### Endpoint Testing ✅
```bash
# Test input data telemetri
curl "http://localhost/green_house/input.php?suhu=25.5&lembab=65&fan1=1&fan2=0&pompa=0"

# Test control (buat command)
curl "http://localhost/green_house/control.php?fan1=1&fan2=0&pompa=1"

# Test get command
curl "http://localhost/green_house/get_command.php"

# Test update command
curl "http://localhost/green_house/update_command.php?id=1"
```

**Expected Response:**
```json
{"ok": true, "id": 1}
```

### Arduino Testing ✅
- [ ] Sketch compile tanpa error
- [ ] Upload berhasil
- [ ] Serial Monitor menampilkan data CSV
- [ ] LCD menampilkan suhu & lembab
- [ ] WiFi connect (cek "WiFi: Connected!")
- [ ] Data terkirim ke server (cek database `telemetry`)

### Manual Control Testing ✅
- [ ] Toggle switch di web berfungsi
- [ ] Arduino polling command setiap 5 detik
- [ ] Relay mengubah status sesuai command
- [ ] Notification muncul di dashboard

---

## 🔧 Troubleshooting Cepat

### Database Error
```bash
# Cek MySQL running
sudo systemctl status mysql

# Restart MySQL
sudo systemctl restart mysql
```

### Arduino WiFi Tidak Connect
1. Cek SSID & password benar
2. Cek ESP-01 mendapat 3.3V stabil (≥300mA)
3. Test AT command manual:
```cpp
AT+RST
AT+CWJAP="YourSSID","YourPassword"
AT+CIFSR  // Cek IP address
```

### Command Tidak Dieksekusi
1. Cek Serial Monitor - cari "Command: Connect failed"
2. Pastikan polling interval aktif (setiap 5 detik)
3. Cek database `control_commands` - adakah `executed=0`?
4. Test endpoint manual dari browser

### Dashboard Blank
1. Clear browser cache (Ctrl+F5)
2. Cek error log: `tail -f /var/log/apache2/error.log`
3. Cek permission file PHP: `chmod 755 *.php`

---

## 📊 Flow System

```
┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│   Arduino    │────────▶│  Web Server  │────────▶│  Database    │
│              │  Data   │              │         │  MySQL       │
│  DHT + LCD   │ (GET)   │  input.php   │  Save   │  telemetry   │
│  Relay       │         │              │         │              │
└──────────────┘         └──────────────┘         └──────────────┘
       ▲                         │                         │
       │                         ▼                         │
       │              ┌──────────────┐                     │
       │              │  Dashboard   │                     │
       │              │  index.php   │                     │
       │              │              │                     │
       │              │  Toggle Btn  │                     │
       │              └──────────────┘                     │
       │                         │                         │
       │  Command      ┌──────────────┐         Query      │
       │  (Poll 5s)    │ control.php  │◀──────────────────┘
       └───────────────│              │
         Every 5s      │ get_command  │
                       │ update_cmd   │
                       └──────────────┘
```

---

## 🎯 Next Steps

1. ✅ Install hardware sesuai wiring diagram
2. ✅ Upload Arduino sketch
3. ✅ Setup database & web
4. ✅ Test semua fitur
5. ✅ Monitor dashboard
6. ✅ Tweak ambang suhu/lembap jika perlu

---

**Selamat! Sistem Green House Anda siap digunakan! 🌱**

Untuk dokumentasi lengkap, baca [README.md](README.md)

