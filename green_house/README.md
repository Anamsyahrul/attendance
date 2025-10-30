# 🌱 Sistem Kontrol Green House Otomatis - Dokumentasi Lengkap

Sistem kontrol otomatis untuk greenhouse berbasis Arduino UNO dengan monitoring web real-time. Sistem ini mengontrol kipas dan pompa air berdasarkan sensor suhu dan kelembapan, serta mengirim data telemetri ke server web untuk visualisasi.

---

## 📋 Daftar Isi

1. [Overview Sistem](#overview-sistem)
2. [Komponen yang Diperlukan](#komponen-yang-diperlukan)
3. [Instalasi Hardware](#instalasi-hardware)
4. [Setup Software Arduino](#setup-software-arduino)
5. [Setup Server Web](#setup-server-web)
6. [Konfigurasi Jaringan](#konfigurasi-jaringan)
7. [Cara Penggunaan](#cara-penggunaan)
8. [Troubleshooting](#troubleshooting)
9. [Maintenance](#maintenance)

---

## 🎯 Overview Sistem

### Spesifikasi Sistem

**Hardware:**
- **Controller:** Arduino UNO (ATmega328P)
- **Sensor:** DHT22 (atau DHT11)
- **Display:** LCD 16x2 I2C
- **Konektivitas:** ESP-01 (ESP8266 WiFi)
- **Aktuator:** 2 Kipas DC + 1 Pompa Air
- **Kontrol:** Modul Relay 3 Channel

**Software:**
- **Arduino IDE:** Sketch C/C++
- **Backend:** PHP + MySQL
- **Frontend:** HTML5 + Canvas.js

### Logika Kontrol

```
IF suhu > 30°C  → Kipas 1 & 2 ON
IF lembap < 60% → Pompa ON
IF sensor gagal 5x → Semua relay OFF (fail-safe)
```

### Arsitektur Sistem

```
┌─────────────────┐         ┌──────────────────┐
│   Arduino UNO   │────────▶│   ESP-01 WiFi    │
│                 │         │                  │
│  DHT22 Sensor   │         │  AT Commands     │
│  LCD 16x2 I2C   │         │  HTTP GET        │
│  Relay Module   │         └────────┬─────────┘
└─────────────────┘                  │
                                     │
                              ┌──────▼──────┐
                              │  Web Server │
                              │             │
                              │  PHP + MySQL│
                              │  Dashboard  │
                              └─────────────┘
```

---

## 🔧 Komponen yang Diperlukan

### Hardware Arduino

| Komponen | Spesifikasi | Jumlah |
|----------|-------------|--------|
| Arduino UNO | ATmega328P | 1 |
| Sensor DHT22 | Suhu & Kelembapan | 1 |
| LCD 16x2 | I2C Module | 1 |
| ESP-01 | ESP8266 WiFi | 1 |
| Modul Relay | 3 Channel (Low Level Trigger) | 1 |
| Kipas DC | 5V atau 12V | 2 |
| Pompa Air | DC 5V/12V | 1 |
| Resistor 10kΩ | Pull-up DHT | 1 |
| Breadboard | Standard | 1 |
| Jumper Wires | Female-Male | ~20 |
| Power Supply | 5V 2A (untuk kipas/pompa) | 1 |
| Power Supply | 3.3V 300mA (untuk ESP-01) | 1 |

### Software Requirements

| Software | Versi | Link |
|----------|-------|------|
| Arduino IDE | 1.8+ | [arduino.cc](https://www.arduino.cc/en/software) |
| PHP | 7.4+ | [php.net](https://php.net) |
| MySQL | 5.7+ | [mysql.com](https://mysql.com) |
| XAMPP/LAMP | Latest | [apachefriends.org](https://apachefriends.org) |

### Library Arduino

Install via Library Manager:
```
1. DHT sensor library (Adafruit)
2. LiquidCrystal_I2C (Frank de Brabander)
3. Wire (Built-in Arduino)
4. SoftwareSerial (Built-in Arduino)
```

---

## 🔌 Instalasi Hardware

### Diagram Wiring Lengkap

```
┌─────────────────────────────────────────────────────────────┐
│                        ARDUINO UNO                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────┐                                                │
│  │  DHT22  │                                                │
│  │    D2   │─────────────── D2 (Arduino)                   │
│  │   VCC   │─────────────── 5V                             │
│  │   GND   │─────────────── GND                            │
│  └─────────┘                                                │
│                                                             │
│  ┌─────────┐                                                │
│  │ LCD I2C │                                                │
│  │  SDA    │─────────────── A4 (SDA)                       │
│  │  SCL    │─────────────── A5 (SCL)                       │
│  │  VCC    │─────────────── 5V                             │
│  │  GND    │─────────────── GND                            │
│  └─────────┘                                                │
│                                                             │
│  ┌─────────┐                                                │
│  │  Relay  │                                                │
│  │  IN1    │─────────────── D3 (Kipas 1)                   │
│  │  IN2    │─────────────── D4 (Kipas 2)                   │
│  │  IN3    │─────────────── D5 (Pompa)                     │
│  │  VCC    │─────────────── 5V                             │
│  │  GND    │─────────────── GND                            │
│  └─────────┘                                                │
│                                                             │
│  ┌─────────┐                                                │
│  │ ESP-01  │                                                │
│  │   RX    │←─ Level Shifter ──── D10 (Arduino TX)        │
│  │   TX    │──────────────────────── D11 (Arduino RX)      │
│  │  VCC    │──────────────────────── 3.3V (External)       │
│  │  GND    │──────────────────────── GND                   │
│  └─────────┘                                                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Step-by-Step Wiring

#### 1. DHT22 Sensor
```
DHT22 → Arduino UNO
──────   ────────────
VCC   →  5V
GND   →  GND
Data  →  D2 (+ resistor 10kΩ pull-up ke VCC)
```

#### 2. LCD I2C Module
```
LCD I2C → Arduino UNO
────────   ────────────
VCC     →  5V
GND     →  GND
SDA     →  A4
SCL     →  A5
```

**Catatan:** Jika LCD tidak tampil, cek I2C address:
- Default: `0x27`
- Alternatif: `0x3F`

Gunakan I2C Scanner untuk deteksi:
```cpp
#include <Wire.h>
void setup() {
  Wire.begin();
  Serial.begin(9600);
  Serial.println("I2C Scanner");
  for(byte addr = 1; addr < 127; addr++) {
    Wire.beginTransmission(addr);
    if(Wire.endTransmission() == 0) {
      Serial.print("Found: 0x"); Serial.println(addr, HEX);
    }
  }
}
void loop() {}
```

#### 3. Modul Relay (Aktif LOW)
```
Relay Module → Arduino UNO
────────────   ────────────
IN1 (Fan1)  →  D3
IN2 (Fan2)  →  D4
IN3 (Pump)  →  D5
VCC         →  5V
GND         →  GND

Relay Module → Aktuator
────────────   ────────────
COM         →  NEGATIF kipas/pompa
NO          →  POSITIF kipas/pompa (via power supply eksternal)
```

**CATATAN PENTING:**
- Pastikan modul relay Anda adalah **aktif LOW**
- LOW = Relay ON (menyentuh)
- HIGH = Relay OFF (terbuka)

#### 4. ESP-01 WiFi Module

**⚠️ PERHATIAN: ESP-01 hanya 3.3V!**

```
ESP-01        → Arduino UNO
───────          ────────────
RX             → D10 (via level shifter/resistor divider)
TX             → D11 (direct, ESP 3.3V tolerant untuk RX UNO)
VCC            → 3.3V EXTERNAL (≥300mA)
GND            → GND

Level Shifter (opsional, disarankan):
Arduino 5V → [10kΩ] → ESP RX → [20kΩ] → GND
```

**Power Supply ESP-01:**
- Gunakan regulator 3.3V eksternal minimal 300mA
- JANGAN ambil arus dari Arduino UNO (tidak stabil)
- Contoh: LM1117-3.3V, AMS1117-3.3V

#### 5. Koneksi Aktuator

```
Power Supply Eksternal:
    [+] 5V/12V
    │
    ├──→ [+] Kipas 1
    │    │
    │    └──→ [-] Kipas 1 ← NO1 (Relay 1) ← COM1 (Relay 1)
    │
    ├──→ [+] Kipas 2
    │    │
    │    └──→ [-] Kipas 2 ← NO2 (Relay 2) ← COM2 (Relay 2)
    │
    ├──→ [+] Pompa
    │    │
    │    └──→ [-] Pompa ← NO3 (Relay 3) ← COM3 (Relay 3)
    │
    └──→ GND Arduino

JANGAN mengambil arus besar dari pin 5V Arduino!
```

### Checklist Wiring

- [ ] Semua GND terhubung ke GND Arduino (common ground)
- [ ] DHT22: Data ke D2 + pull-up 10kΩ
- [ ] LCD I2C: SDA ke A4, SCL ke A5
- [ ] Relay: IN1→D3, IN2→D4, IN3→D5, VCC→5V
- [ ] ESP-01: RX ke D10 (via level shifting), TX ke D11
- [ ] ESP-01: VCC ke 3.3V external, GND ke GND
- [ ] Kipas & Pompa: via relay dengan power supply eksternal
- [ ] Tidak ada short circuit pada breadboard

---

## 💻 Setup Software Arduino

### 1. Install Arduino IDE

Download dan install Arduino IDE dari [arduino.cc](https://www.arduino.cc/en/software).

### 2. Install Library

Buka Arduino IDE → **Tools** → **Manage Libraries** → Search dan install:

```
1. "DHT sensor library" by Adafruit
2. "LiquidCrystal_I2C" by Frank de Brabander
```

Library built-in (tidak perlu install):
- Wire
- SoftwareSerial

### 3. Konfigurasi Sketch

Buka file `green_house_auto.ino` di Arduino IDE.

#### Edit Konfigurasi Wajib:

```cpp
// Di baris 53-55, edit:
const char* WIFI_SSID = "YourSSID";        // Nama WiFi Anda
const char* WIFI_PASS = "YourPassword";     // Password WiFi
const char* WIFI_HOST = "192.168.1.10";     // IP server web
```

**Contoh:**
```cpp
const char* WIFI_SSID = "MyHome_WiFi";
const char* WIFI_PASS = "Secret123!";
const char* WIFI_HOST = "192.168.1.100";
```

#### Opsi Konfigurasi (Opsional):

```cpp
#define USE_DHT11             0     // Ubah ke 1 jika pakai DHT11
#define LCD_I2C_ADDR         0x27   // Ubah ke 0x3F jika LCD tidak tampil
#define FAN_ON_TEMP_C        30.0   // Ambang suhu kipas ON
#define PUMP_ON_HUMID_PCT    60.0   // Ambang lembap pompa ON
```

### 4. Upload ke Arduino

1. Pilih board: **Tools** → **Board** → **Arduino Uno**
2. Pilih port: **Tools** → **Port** → COMx (Windows) atau /dev/ttyUSBx (Linux)
3. Klik **Upload** (atau Ctrl+U)
4. Tunggu hingga selesai: "Done uploading"

### 5. Monitor Serial

Buka **Tools** → **Serial Monitor** → Set baudrate **115200**.

Anda akan melihat:
```
========================================
Green House Control System v1.0
========================================
Relays initialized (OFF)
LCD initialized
DHT sensor initialized
ESP-01 SoftwareSerial initialized
Setup complete. Starting main loop...
CSV: millis,temp_c,humid_pct,fan1,fan2,pump
```

---

## 🌐 Setup Server Web

### 1. Install XAMPP/LAMP

**Windows/Linux:**
```bash
# Download XAMPP dari https://apachefriends.org
# Install di default location
```

**Linux (Ubuntu/Debian):**
```bash
sudo apt update
sudo apt install apache2 mysql-server php php-mysql
```

### 2. Buat Database

Buka terminal atau phpMyAdmin:

```bash
# Login MySQL
mysql -u root -p

# Buat database
CREATE DATABASE greenhouse;
USE greenhouse;

# Import schema
SOURCE /path/to/green_house/database_schema.sql;

# Verifikasi
SHOW TABLES;
DESCRIBE telemetry;
```

**Via phpMyAdmin:**
1. Buka `http://localhost/phpmyadmin`
2. Klik **New** → buat database `greenhouse`
3. Import file `database_schema.sql`

### 3. Konfigurasi Database

Edit file `config.php`:

```php
$db_config = [
    'host'     => 'localhost',
    'dbname'   => 'greenhouse',
    'username' => 'root',
    'password' => 'your_password_here',  // Edit ini!
    'charset'  => 'utf8mb4'
];
```

### 4. Deploy File Web

Salin semua file ke web directory:

**XAMPP (Windows):**
```
C:\xampp\htdocs\green_house\
```

**XAMPP (Linux):**
```
/opt/lampp/htdocs/green_house/
```

**LAMP (Linux):**
```
/var/www/html/green_house/
```

Atau gunakan symlink:
```bash
sudo ln -s /opt/lampp/htdocs/green_house /var/www/html/green_house
```

### 5. Set Permission (Linux)

```bash
sudo chown -R www-data:www-data /var/www/html/green_house
sudo chmod -R 755 /var/www/html/green_house
```

### 6. Test Endpoint

Buka browser:
```
http://localhost/green_house/index.php
```

Atau test endpoint input:
```
http://localhost/green_house/input.php?suhu=25.5&lembab=55.0&fan1=1&fan2=1&pompa=0
```

Respon JSON:
```json
{"ok": true, "id": 1}
```

---

## 📡 Konfigurasi Jaringan

### 1. Konfigurasi ESP-01 AT Commands

Upload sketch Arduino, lalu buka Serial Monitor:

```
AT                    # Cek koneksi
AT+RST                # Reset ESP-01
AT+CWMODE=1           # Station mode
AT+CWLAP              # Scan WiFi
AT+CWJAP="SSID","PASS"  # Join WiFi
AT+CIPSTA?            # Cek IP ESP-01
```

### 2. Konfigurasi IP Server

Pastikan server web dan Arduino dalam jaringan yang sama:

**Contoh:**
```
Server Web:    192.168.1.100
Arduino ESP:   192.168.1.101 (auto-assigned oleh router)
Gateway:       192.168.1.1
Subnet:        255.255.255.0
```

### 3. Firewall & Port

Jika pakai firewall, buka port 80 untuk HTTP:

**Linux (ufw):**
```bash
sudo ufw allow 80/tcp
sudo ufw reload
```

**Windows Firewall:**
1. Buka Windows Firewall
2. Advanced Settings
3. Inbound Rules → New Rule
4. Port → TCP 80 → Allow

### 4. Test Koneksi dari Arduino

Di Serial Monitor, test endpoint:

```
AT+CIPSTART="TCP","192.168.1.100",80
AT+CIPSEND=80
GET /green_house/input.php?suhu=25.5&lembab=55 HTTP/1.1
Host: 192.168.1.100
Connection: close

```

Respon:
```
200 OK
{"ok": true, "id": 2}
```

---

## 🚀 Cara Penggunaan

### 1. Startup Sistem

1. **Nyalakan Arduino** → tunggu boot (~3 detik)
2. **Cek LCD:**
   - Baris 0: "Green House"
   - Baris 1: "Initializing..."
3. **Monitor Serial** → CSV data mulai muncul
4. **Cek Web Dashboard:** `http://localhost/green_house/index.php`

### 2. Operasi Normal

**LCD Display:**
```
Baris 0: S: 28.5C H: 65.0%
Baris 1: F1:F F2:F P:F
```
- `S:` Suhu (°C)
- `H:` Kelembapan (%)
- `F1/F2:` Status Kipas (O=ON, F=OFF)
- `P:` Status Pompa (O=ON, F=OFF)

**Contoh Logika:**
- Suhu 32.5°C → `F1:O F2:O` (dua kipas ON)
- Lembap 55% → `P:O` (pompa ON)
- Suhu 28°C + Lembap 65% → semua OFF

### 3. Monitor Web

**Dashboard Features:**
- ✅ Statistik ringkas (suhu terkini, lembap, jumlah data)
- ✅ Filter rentang tanggal
- ✅ Grafik garis suhu & kelembapan
- ✅ Tabel data 50 terbaru
- ✅ Status aktual kipas & pompa

**Refresh:** Browser auto-refresh manual (atau gunakan plugin)

### 4. Log CSV (Serial Monitor)

Format output:
```
millis,temp_c,humid_pct,fan1,fan2,pump
0,25.5,65.0,0,0,0
2000,28.3,62.1,0,0,0
4000,32.5,58.7,1,1,0
```

**Export:** Copy-paste ke file `.csv` untuk analisis

---

## 🔧 Troubleshooting

### LCD Tidak Tampil

**Gejala:** Blank atau karakter aneh

**Solusi:**
1. Cek I2C address: ubah `LCD_I2C_ADDR` ke `0x3F`
2. Cek wiring SDA (A4) & SCL (A5)
3. Cek VCC → 5V, GND → GND
4. Cek kontras potentiometer (jika ada)

### DHT Sensor NaN

**Gejala:** Serial Monitor: `DHT read failed`

**Solusi:**
1. Cek wiring: Data ke D2, VCC ke 5V, GND ke GND
2. Tambah resistor pull-up 10kΩ (VCC → Data)
3. Pastikan DHT22 mendapat catu daya stabil
4. Cek library DHT terinstall

### Relay Tidak Berfungsi

**Gejala:** Kipas/pompa tidak menyala

**Solusi:**
1. **Cek aktif LOW:** LED relay harus menyala saat pin LOW
2. Cek wiring IN relay ke D3/D4/D5
3. Cek NC/NO relay (gunakan NO untuk Normally Open)
4. Cek power supply untuk kipas/pompa
5. Test relay manual: `digitalWrite(RELAY_FAN1, LOW);`

### ESP-01 Tidak Connect WiFi

**Gejala:** Serial Monitor: `WiFi: Join failed`

**Solusi:**
1. Cek SSID & Password di sketch
2. Cek ESP-01 mendapat 3.3V stabil (≥300mA)
3. Cek RX/TX wiring (D10/D11)
4. Test AT command manual di Serial Monitor:
   ```
   AT+RST
   AT+CWMODE=1
   AT+CWLAP
   AT+CWJAP="YourSSID","YourPassword"
   ```
5. Pastikan jarak ke router WiFi tidak terlalu jauh

### Endpoint HTTP Gagal

**Gejala:** Web tidak menerima data

**Solusi:**
1. Test endpoint dari browser:
   ```
   http://localhost/green_house/input.php?suhu=25.5&lembab=55&fan1=1&fan2=1&pompa=0
   ```
2. Cek `config.php`: password database benar?
3. Cek MySQL service running
4. Cek firewall port 80
5. Cek URL di Arduino sesuai dengan path server

### Web Dashboard Kosong

**Gejala:** Tidak ada data di tabel

**Solusi:**
1. Cek database `greenhouse` dan tabel `telemetry` ada
2. Cek permission file PHP (755)
3. Buka PHP error log:
   ```bash
   tail -f /var/log/apache2/error.log  # Linux
   # Atau cek XAMPP log
   ```
4. Test query manual:
   ```sql
   SELECT * FROM telemetry ORDER BY created_at DESC LIMIT 10;
   ```

---

## 🛠️ Maintenance

### Backup Database

**Manual:**
```bash
mysqldump -u root -p greenhouse > greenhouse_backup.sql
```

**Otomatis (cron Linux):**
```bash
# Edit crontab
crontab -e

# Tambah (backup setiap hari jam 2 pagi)
0 2 * * * mysqldump -u root -pYOURPASS greenhouse > /backup/greenhouse_$(date +\%Y\%m\%d).sql
```

### Pembersihan Data Lama

**SQL:**
```sql
-- Hapus data > 30 hari
DELETE FROM telemetry WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Optimize table
OPTIMIZE TABLE telemetry;
```

### Update Firmware ESP-01

Jika ESP-01 rusak atau perlu update:
1. Download ESP8266 AT firmware
2. Gunakan Arduino sebagai programmer (FTDI FT232)
3. Flash via esptool.py

### Monitoring Log

**Serial Monitor:**
- Export CSV secara berkala
- Analisis trend suhu/lembap
- Cek konsumsi power

**Web Dashboard:**
- Pantau lewat browser secara berkala
- Set filter tanggal untuk laporan bulanan
- Export data untuk analisis

---

## 📞 Support & Referensi

### File Penting

- `green_house_auto.ino` - Sketch Arduino
- `database_schema.sql` - Struktur database
- `config.php` - Konfigurasi database
- `input.php` - Endpoint API
- `index.php` - Dashboard web

### Dokumentasi Library

- [DHT Library](https://github.com/adafruit/DHT-sensor-library)
- [LiquidCrystal_I2C](https://github.com/johnrickman/LiquidCrystal_I2C)
- [ESP8266 AT Commands](https://docs.espressif.com/projects/esp-at/en/latest/AT_Command_Set/)
- [Arduino SoftwareSerial](https://www.arduino.cc/en/Reference/SoftwareSerial)

### FAQ

**Q: Bisakah pakai DHT11?**
A: Ya, ubah `#define USE_DHT11 1` di baris 28.

**Q: Bisa pakai relay aktif HIGH?**
A: Ya, ubah `activeLowWrite()` function atau gunakan inverter logic.

**Q: Bisa pakai LCD non-I2C?**
A: Ya, gunakan library LiquidCrystal standard, ubah wiring ke parallel 4-bit atau 8-bit.

**Q: Bisa tanpa ESP-01?**
A: Ya, komentar/hapus semua bagian WiFi. Sistem kontrol tetap berjalan.

**Q: Data tersimpan tapi tidak muncul di dashboard?**
A: Cek filter tanggal di form, atau refresh browser dengan clear cache.

---

## 📄 License

Proyek ini open source, bebas digunakan untuk keperluan personal maupun komersial.

---

**Dokumentasi dibuat:** 2024
**Versi:** 1.0
**Status:** Production Ready ✅

