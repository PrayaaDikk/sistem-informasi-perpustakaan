INSERT INTO users (id_user, username, password_hash, role) VALUES
    (1, 'admin', '$2y$12$pUX5FprxUGJ5tLRW83PKXupvegpEoN.riZkTkZrRkEROOFYsTUPk.', 'admin'),
    (2, 'petugas', '$2y$12$2wSrzk6XQJwU88lTBxhMA.EA53xB4gFu76vxG1z.q4y8mTHwv0.d6', 'petugas'),
    (3, 'anggota1', '$2y$12$Cmc0tPa.erugdH7VwkiLoudsqbKSsr4tkfi5P.H0QEPZ7/eShKTne', 'anggota'),
    (4, 'anggota2', '$2y$12$Cmc0tPa.erugdH7VwkiLoudsqbKSsr4tkfi5P.H0QEPZ7/eShKTne', 'anggota');

INSERT INTO anggota (id_anggota, id_user, nomor_anggota, nama, email, no_hp, status, masa_berlaku) VALUES
    (1, 3, 'A-001', 'Sari Wulandari', 'sari@example.test', '081200000001', 'aktif', '2027-12-31'),
    (2, 4, 'A-002', 'Budi Santoso', 'budi@example.test', '081200000002', 'aktif', '2027-12-31');

INSERT INTO petugas (id_petugas, id_user, nama, jabatan) VALUES
    (1, 2, 'Rina Permata', 'Petugas Layanan');

INSERT INTO kategori (id_kategori, nama) VALUES
    (1, 'Fiksi'),
    (2, 'Nonfiksi'),
    (3, 'Referensi');

INSERT INTO buku (id_buku, id_kategori, isbn, judul, pengarang, penerbit, tahun_terbit, stok, lokasi_rak) VALUES
    (1, 1, '978-602-0001-001', 'Laut Bercermin', 'Leila S. Chudori', 'Pustaka Jaya', 2018, 5, 'A-01'),
    (2, 1, '978-602-0001-002', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, 3, 'A-02'),
    (3, 2, '978-602-0002-001', 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 4, 'B-04'),
    (4, 2, '978-602-0002-002', 'Thinking, Fast and Slow', 'Daniel Kahneman', 'Fajar Pustaka Baru', 2013, 0, 'B-05'),
    (5, 3, '978-602-0003-001', 'Kamus Besar Bahasa Indonesia', 'Tim Penyusun', 'Balai Pustaka', 2016, 2, 'C-01'),
    (6, 1, '978-602-0001-003', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 0, 'A-03'),
    (7, 2, '978-602-0002-003', 'Sapiens', 'Yuval Noah Harari', 'Alfabeta', 2015, 1, 'B-06'),
    (8, 3, '978-602-0003-002', 'Ensiklopedia Dunia', 'Tim Editor', 'Ichtiar Baru Van Hoeve', 2010, 2, 'C-02');

INSERT INTO aturan (id_aturan, maks_buku, lama_pinjam_hari, maks_perpanjang, tarif_denda_per_hari) VALUES
    (1, 3, 7, 2, 1000.00);
