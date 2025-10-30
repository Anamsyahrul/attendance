# Panduan Deployment & Operasional

Dokumen ini merangkum opsi deployment untuk Sistem Kehadiran ESP32 + Web, mencakup setup Docker, layanan web produksi dengan nginx + SSL, strategi backup, serta otomasi maintenance.

## 1. Struktur Produksi yang Disarankan

- **Basis OS**: Ubuntu Server 22.04 LTS atau Debian 12.
- **Komponen utama**:
  - PHP-FPM 8.1+
  - MariaDB/MySQL 10.5+
  - nginx sebagai reverse proxy + SSL (Let’s Encrypt)
  - Supervisor/systemd untuk job periodik opsional
- **Lokasi aplikasi**: `/var/www/attendance`

## 2. Deployment via Docker Compose

Contoh `docker-compose.yml` minimal:

```yaml
version: '3.9'
services:
  app:
    image: php:8.2-apache
    container_name: attendance_app
    restart: unless-stopped
    volumes:
      - ./web:/var/www/html/web
      - ./firmware:/var/www/html/firmware
      - ./docs:/var/www/html/docs
    environment:
      APP_TZ: Asia/Jakarta
    depends_on:
      - db

  db:
    image: mariadb:11
    container_name: attendance_db
    restart: unless-stopped
    environment:
      MYSQL_ROOT_PASSWORD: example
      MYSQL_DATABASE: attendance
    volumes:
      - db_data:/var/lib/mysql

  adminer:
    image: adminer
    restart: unless-stopped
    ports:
      - "8080:8080"

volumes:
  db_data:
```

Setelah kontainer berjalan:

```bash
# kontainer app
docker compose up -d
# import schema & seed
cat web/sql/schema.sql | docker compose exec -T db mysql -u root -pexample attendance
cat web/sql/seed.sql | docker compose exec -T db mysql -u root -pexample attendance
```

Simpan file `.env.php` di volume terpasang agar tidak hilang saat rebuild (`volumes: ./config/.env.php:/var/www/html/web/.env.php`).

## 3. nginx Reverse Proxy + SSL

Contoh konfigurasi `/etc/nginx/sites-available/attendance.conf`:

```nginx
server {
    listen 80;
    server_name attendance.example.sch.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name attendance.example.sch.id;

    ssl_certificate     /etc/letsencrypt/live/attendance.example.sch.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/attendance.example.sch.id/privkey.pem;

    root /var/www/attendance/web/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    }

    location ~* \.(log|sql)$ {
        deny all;
    }
}
```

Aktifkan kemudian jalankan Certbot:

```bash
sudo ln -s /etc/nginx/sites-available/attendance.conf /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx -d attendance.example.sch.id
```

## 4. Strategi Backup

1. **Database** – gunakan `scripts/backup_db.sh`:
   ```bash
   DB_HOST=127.0.0.1 DB_USER=root DB_PASS=secret DB_NAME=attendance    BACKUP_DIR=/var/backups/attendance ./scripts/backup_db.sh
   ```
   Jadwalkan dengan cron (`crontab -e`):
   ```cron
   0 2 * * * cd /var/www/attendance && DB_PASS=secret BACKUP_DIR=/var/backups/attendance ./scripts/backup_db.sh >> /var/log/attendance_backup.log 2>&1
   ```

2. **File aplikasi** – sinkronkan `web/.env.php`, `docs/`, `scripts/` via rsync atau snapshot VM.

3. **Verifikasi** – lakukan restore drill minimal 3 bulan sekali.

## 5. Audit & Monitoring

- Gunakan halaman **Audit** untuk memantau setiap perubahan yang dilakukan admin.
- Tambahkan log server (nginx, PHP) ke stack ELK/Promtail + Grafana bila diperlukan.
- Opsional: integrasi ping/health ke sistem monitoring (Prometheus, Uptime Kuma) dengan endpoint `web/api/health.php`.

## 6. Testing & CI

### 6.1 Strukur
- `tests/` – direktori unit/integration test (PHPUnit).
- `phpunit.xml.dist` – konfigurasi dasar.
- `tests/README.md` – petunjuk menjalankan test.

Jalankan:
```bash
composer install
vendor/bin/phpunit
```

### 6.2 Manual Checklist
- Cek login/logout, ganti kredensial admin.
- Tambah/ubah/hapus log kehadiran, verifikasi audit.
- Uji export CSV/PDF dan backup script.
- Simulasikan offline (ganti Wi-Fi) dan pastikan log tersimpan di microSD lalu sinkron.

## 7. Pengelolaan Firmware

- Simpan berkas `.bin` hasil kompilasi di folder `firmware/releases/` per versi.
- Pastikan `config.h` memuat endpoint produksi dan secret baru.
- Rencanakan OTA update (misal menggunakan AsyncElegantOTA) pada rilis selanjutnya.
- Dokumentasikan setiap perubahan hardware/firmware di `CHANGELOG.md`.

## 8. Recovery Scenario

- Bila server down: restore DB dari backup terbaru, deploy repo, salin `.env.php`.
- Bila perangkat hilang: nonaktifkan DEVICE_ID di tabel `devices`, keluarkan secret baru, flash firmware.
- Bila data attendance rusak: import ulang dari backup microSD (CSV).

## 9. Checklist Pra-GoLive

- [ ] Domain + HTTPS aktif
- [ ] Cron backup berjalan, diuji restore
- [ ] Akun admin non-default
- [ ] Audit log diverifikasi
- [ ] Instruksi operator dicetak (lihat README)

---
Untuk diskusi lebih lanjut atau menambahkan langkah otomasi lain (CI/CD, telemetry firmware, dsb) cukup tambahkan catatan pada dokumen ini.
