CREATE TABLE IF NOT EXISTS notifikasi (
    id_notifikasi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT UNSIGNED NOT NULL,
    judul VARCHAR(150) NOT NULL,
    pesan TEXT NOT NULL,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dibaca_pada TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT fk_notifikasi_anggota FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE,
    INDEX idx_notifikasi_anggota (id_anggota, dibaca_pada, dibuat_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

UPDATE peminjaman
SET status = 'terlambat'
WHERE status = 'dipinjam'
  AND tanggal_jatuh_tempo < CURDATE();
