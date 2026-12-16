SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS audit_log;
DROP TABLE IF EXISTS denda;
DROP TABLE IF EXISTS detail_peminjaman;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS reservasi;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS petugas;
DROP TABLE IF EXISTS anggota;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS aturan;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('anggota', 'petugas', 'admin') NOT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE anggota (
    id_anggota INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNSIGNED NOT NULL UNIQUE,
    nomor_anggota VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    no_hp VARCHAR(30) NOT NULL,
    status ENUM('aktif', 'diblokir', 'kedaluwarsa') NOT NULL DEFAULT 'aktif',
    masa_berlaku DATE NOT NULL,
    CONSTRAINT fk_anggota_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE petugas (
    id_petugas INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNSIGNED NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    CONSTRAINT fk_petugas_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE kategori (
    id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE buku (
    id_buku INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT UNSIGNED NOT NULL,
    isbn VARCHAR(32) NOT NULL,
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(150) NOT NULL,
    penerbit VARCHAR(150) NOT NULL,
    tahun_terbit SMALLINT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    lokasi_rak VARCHAR(50) NOT NULL,
    CONSTRAINT chk_buku_stok CHECK (stok >= 0),
    CONSTRAINT fk_buku_kategori FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE RESTRICT,
    INDEX idx_buku_pencarian (judul, pengarang, isbn)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE aturan (
    id_aturan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    maks_buku INT UNSIGNED NOT NULL,
    lama_pinjam_hari INT UNSIGNED NOT NULL,
    maks_perpanjang INT UNSIGNED NOT NULL,
    tarif_denda_per_hari DECIMAL(12,2) NOT NULL,
    CONSTRAINT chk_aturan_nilai CHECK (maks_buku > 0 AND lama_pinjam_hari > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE peminjaman (
    id_peminjaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT UNSIGNED NOT NULL,
    id_petugas INT UNSIGNED NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    tanggal_kembali DATE NULL,
    jumlah_perpanjang TINYINT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('dipinjam', 'dikembalikan', 'terlambat') NOT NULL DEFAULT 'dipinjam',
    CONSTRAINT fk_peminjaman_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE RESTRICT,
    CONSTRAINT fk_peminjaman_petugas FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas) ON DELETE SET NULL,
    INDEX idx_peminjaman_anggota (id_anggota, status),
    INDEX idx_peminjaman_tempo (status, tanggal_jatuh_tempo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE detail_peminjaman (
    id_detail INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT UNSIGNED NOT NULL,
    id_buku INT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    CONSTRAINT chk_detail_jumlah CHECK (jumlah > 0),
    CONSTRAINT fk_detail_peminjaman FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman) ON DELETE CASCADE,
    CONSTRAINT fk_detail_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE RESTRICT,
    UNIQUE KEY unik_peminjaman (id_peminjaman),
    INDEX idx_detail_buku (id_buku)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE denda (
    id_denda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_peminjaman INT UNSIGNED NOT NULL,
    jumlah_hari INT UNSIGNED NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    status_bayar ENUM('belum lunas', 'lunas') NOT NULL DEFAULT 'belum lunas',
    tanggal_bayar DATE NULL,
    CONSTRAINT fk_denda_peminjaman FOREIGN KEY (id_peminjaman) REFERENCES peminjaman(id_peminjaman) ON DELETE CASCADE,
    UNIQUE KEY unik_denda_peminjaman (id_peminjaman)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reservasi (
    id_reservasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT UNSIGNED NOT NULL,
    id_buku INT UNSIGNED NOT NULL,
    tanggal_reservasi DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('menunggu', 'siap', 'dibatalkan', 'selesai') NOT NULL DEFAULT 'menunggu',
    CONSTRAINT fk_reservasi_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE RESTRICT,
    CONSTRAINT fk_reservasi_buku FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE RESTRICT,
    INDEX idx_reservasi_antrian (id_buku, status, tanggal_reservasi, id_reservasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE audit_log (
    id_audit INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_user INT UNSIGNED NULL,
    aksi VARCHAR(100) NOT NULL,
    entitas VARCHAR(100) NOT NULL,
    entitas_id INT UNSIGNED NULL,
    keterangan TEXT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE SET NULL,
    INDEX idx_audit_waktu (dibuat_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
