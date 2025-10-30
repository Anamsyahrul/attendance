# Panduan Pengujian

Struktur dasar pengujian menggunakan PHPUnit.

## Persiapan

1. Install dependency melalui Composer (jika belum ada):
   ```bash
   composer require --dev phpunit/phpunit
   ```
2. Salin `phpunit.xml.dist` menjadi `phpunit.xml` dan sesuaikan kredensial database uji.
   ```bash
   cp phpunit.xml.dist phpunit.xml
   ```
3. Siapkan database terpisah (mis. `attendance_test`) dan import `web/sql/schema.sql`.

## Menjalankan Test

```bash
vendor/bin/phpunit
```

## Struktur Direkomendasikan

- `tests/Feature/` – pengujian endpoint (menggunakan HTTP client atau langsung memanggil skrip).
- `tests/Unit/` – menguji helper/function (mis. `is_holiday`, `weekly_off_days`).

Contoh sederhana tersedia di `tests/Unit/HelpersTest.php`.
