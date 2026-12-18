# Sistem Informasi Perpustakaan

Aplikasi web sederhana untuk pengelolaan perpustakaan (PHP native + MySQL) dengan peran **Anggota**, **Petugas**, dan **Admin**.

## Fitur utama

- **Anggota**: masuk/daftar, lihat katalog & detail buku, ajukan peminjaman, perpanjang, lihat riwayat & denda, reservasi buku, menerima notifikasi in-app saat reservasi siap diambil.
- **Petugas**: kelola buku/kategori/anggota, proses pengembalian & denda, lihat daftar reservasi, laporan.
- **Admin**: kelola petugas, atur aturan peminjaman/denda, laporan, backup database.

## Kebutuhan

- PHP 8.1+ (ekstensi: `pdo_mysql`, `mbstring`)
- MySQL/MariaDB
- Web server (Apache/Nginx) atau PHP built-in server
- Laragon/XAMPP (opsional, untuk Windows)

## Struktur singkat

- `public/` — document root (entry point `index.php`, aset CSS/JS)
- `app/` — kode aplikasi (controllers, views, services, core, routes)
- `config/` — konfigurasi aplikasi & database
- `database/` — skrip migrasi & seed SQL

## Instalasi

1. **Letakkan project** di folder web server.
    - Contoh Laragon: `C:\laragon\www\sistem-informasi-perpustakaan`

2. **Buat konfigurasi database**.
    - Salin contoh config:
        ```bash
        copy config\database.php.example config\database.php
        ```
    - Sesuaikan isi `config/database.php` (host, port, database, username, password).
    - Alternatif: set environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (dibaca oleh `config/database.php`).

3. **Buat database & jalankan migrasi** (membuat database jika belum ada, lalu menjalankan `database/migrations/*.sql`):

    ```bash
    php database/migrate.php
    ```

4. **(Opsional) Isi data awal/seed**:
    ```bash
    php database/migrate.php --seed
    ```
    Seed akan membuat akun contoh dan data awal (kategori, buku, aturan).

## Menjalankan aplikasi

### Opsi A — Laragon/Apache (disarankan)

1. Pastikan Apache/Nginx dan MySQL berjalan.
2. Arahkan Document Root/vhost ke folder `public/` project, atau akses lewat Laragon.
3. Buka di browser:
    - `http://localhost/sistem-informasi-perpustakaan/public/` (jika document root belum diarahkan ke `public/`)
    - atau `http://sistem-informasi-perpustakaan.test/` (jika vhost Laragon mengarah ke `public/`)

> Catatan: aplikasi menghitung base URL otomatis, jadi bisa berjalan di subfolder maupun root domain.

### Opsi B — PHP built-in server

Jalankan dari root project dengan document root ke `public/`:

```bash
php -S localhost:8000 -t public
```

Lalu buka `http://localhost:8000`.

## Akun awal (setelah seed)

Seed (`database/seeds/001_seed.sql`) membuat akun contoh dengan username:

- Admin: `admin`
- Petugas: `petugas`
- Anggota: `anggota1`, `anggota2`

Password disimpan sebagai hash di seed. Jika perlu kredensial lokal untuk pengujian, atur password melalui update hash di tabel `users` (kolom `password_hash`) atau buat akun baru lewat aplikasi/database.

## Konfigurasi aplikasi

`config/app.php`:

- `name` — nama aplikasi
- `debug` — mode debug (`true`/`false`)
- `timezone` — zona waktu aplikasi (default `Asia/Jakarta`)
- `db_timezone` — offset zona waktu koneksi MySQL (default `+07:00`)

## Menjalankan testing

Pengujian menggunakan skrip PHP sederhana (`tests/run.php`) yang memeriksa logika layanan/validasi dan skenario peminjaman–pengembalian–denda–reservasi ke database.

Prasyarat:

- Konfigurasi database sudah benar (`config/database.php`).
- Migrasi sudah dijalankan (`php database/migrate.php`).

Jalankan dari root project:

```bash
php tests/run.php
```

Hasil:

- Setiap cek ditampilkan sebagai `PASS`/`FAIL`.
- Skrip membuat data uji sementara lalu membersihkannya kembali.
- Exit code `0` jika semua lulus, `1` jika ada yang gagal.

## Catatan

- Backup database dari menu Admin membutuhkan utilitas `mysqldump` tersedia di PATH server.
- Folder `storage/` digunakan untuk kebutuhan penyimpanan aplikasi (mis. backup/log sesuai implementasi). Pastikan dapat ditulis oleh web server.
