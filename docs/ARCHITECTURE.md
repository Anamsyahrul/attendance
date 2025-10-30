# Struktur Proyek Sistem Kehadiran RFID

```
kehadiran/
├─ docs/                     → Dokumentasi pengguna & pengembang
├─ firmware/                 → Firmware ESP32
│  ├─ kehadiran_esp32.ino
│  ├─ config.h
│  └─ tools/, sd_example/
├─ tools/                    → Skrip utilitas global (mis. test_ingest.php)
├─ web/                      → Aplikasi PHP
│  ├─ api/                   → Endpoint JSON (ingest, dashboard, realtime, dll)
│  ├─ classes/               → Helper / service class PHP
│  ├─ public/                → Halaman antarmuka (login, dashboard, dll)
│  ├─ setup/                 → Skrip instalasi & maintenance
│  │  ├─ install/            → Kumpulan migrasi (migrate, rebuild, dsb)
│  │  └─ scripts/            → Utilitas (create_database, check_system, seed)
│  ├─ sql/                   → Berkas schema & seed SQL
│  ├─ tools/                 → Skrip CLI terkait web (seed_demo_data, dsb)
│  ├─ bootstrap.php          → Bootstrap aplikasi (autoload helper)
│  ├─ config.php             → Konfigurasi database & opsi inti
│  └─ uploads/               → Direktori lampiran (diabaikan Git)
└─ README_import.txt         → Catatan impor awal (tetap dipertahankan)
```

## Alur Setup Singkat

1. **Konfigurasi** – salin `.env.example` (jika ada) atau ubah kredensial di `web/config.php`.
2. **Migrasi** – jalankan `php web/create_db.php` untuk membuat database dan migrasi utama (`setup/install/migrate.php`).
3. **Data Contoh** – jalankan `php web/setup/scripts/seed_sample_data.php` jika butuh data ujicoba.
4. **Akses Aplikasi** – buka `http://localhost/kehadiran/web/public/login.php`.

## Skrip Penting

- `web/setup/scripts/create_database.php` – membuat database dan memanggil migrasi utama.
- `web/setup/install/migrate.php` – menjalankan seluruh berkas migrasi SQL (schema + seed).
- `web/setup/install/rebuild_schema.php` – rebuild schema lengkap (drop & create ulang).
- `web/setup/install/rebuild_without_fk.php` – rebuild tanpa constraint FK (untuk debugging data rusak).
- `web/setup/install/rebuild_manual.php` – rebuild manual tabel satu per satu (mode darurat).
- `web/setup/scripts/seed_sample_data.php` – menambahkan sample user, perangkat, dan hari libur.
- `web/setup/scripts/check_system.php` – health check sederhana (DB, tabel, admin, file penting).
- `web/setup/scripts/debug_login.php` – memastikan akun admin tersedia & password default benar.

Semua skrip lama (`install_*.php`, `create_db.php`, dll) kini hanya menjadi _wrapper_ yang memanggil versi baru di `web/setup/` sehingga referensi lama tetap berfungsi.

## Kredensial Bawaan

- **Admin**: username `admin`, kata sandi `admin`
- **Guru (sample data)**: username `Dr. Muhammad Ali`, kata sandi `guru123`
- **Siswa (sample data)**: username `Ahmad Fauzi`, kata sandi `siswa123`

Pengguna baru yang dibuat lewat halaman Manajemen Siswa otomatis memakai nama lengkap sebagai username. Jika kolom password dikosongkan saat aktivasi pertama, sistem mengisi password default sesuai peran (siswa/guru).
