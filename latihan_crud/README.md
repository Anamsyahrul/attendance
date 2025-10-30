# CRUD Offline (Laragon + PHP)

Proyek ini menambahkan scaffold CRUD sederhana dan snippet VS Code agar kamu bisa membuat CRUD dengan cepat tanpa koneksi internet saat ujian.

## Langkah Cepat

- Import skema database: jalankan `schema.sql` di MySQL lokal (Laragon → HeidiSQL/phpMyAdmin).
- Sesuaikan koneksi database di `koneksi.php:6`–`koneksi.php:10` jika nama DB kamu berbeda.
- Buka `crud.php:5`–`crud.php:11` untuk mengubah konfigurasi tabel/kolom sesuai kebutuhanmu.
- Jalankan Laragon (Apache + MySQL) lalu akses `http://localhost/latihan_crud/crud.php` (atau domain otomatis Laragon jika ada).

## File Penting

- `koneksi.php:6` — konfigurasi koneksi PDO (host, dbname, user, pass).
- `crud.php:5` — nama tabel (`$table`) dan primary key (`$primaryKey`).
- `crud.php:7` — daftar kolom (`$fields`) yang otomatis jadi form dan daftar.
- `schema.sql:1` — skema contoh tabel `items` + data contoh.
- `.vscode/php.code-snippets:1` — snippet VS Code untuk mempercepat penulisan CRUD.

## Cara Pakai CRUD Serbaguna

1. Pastikan `koneksi.php` sudah benar ke database lokal kamu.
2. Ubah konfigurasi di bagian atas `crud.php`:
   - `$table` → nama tabel kamu
   - `$primaryKey` → kolom primary key (mis. `id`)
   - `$fields` → daftar kolom yang ingin dikelola (label, tipe, required)
3. Buka `crud.php` di browser. Kamu bisa:
   - Lihat data: mode daftar
   - Tambah data: tombol “Tambah”
   - Edit/Hapus: tombol di setiap baris

Semua query menggunakan PDO prepared statements dan bekerja 100% offline.

## Snippet VS Code (Offline)

Kamu bisa ketik prefix berikut di file PHP lalu tekan Tab:

- `crud-conn-pdo` — template koneksi PDO (Laragon)
- `crud-list` — contoh list data + tombol edit/hapus
- `crud-insert` — template INSERT prepared
- `crud-update` — template UPDATE prepared
- `crud-delete` — template DELETE prepared
- `crud-form` — template form HTML sederhana

Semoga membantu dan lancar ujiannya!

