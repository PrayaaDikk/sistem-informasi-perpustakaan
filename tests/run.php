<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/helpers.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $path = dirname(__DIR__) . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$config = require dirname(__DIR__) . '/config/app.php';
$config['database'] = require dirname(__DIR__) . '/config/database.php';
App\Core\App::boot($config);

$db = App\Core\App::db();
$gagal = 0;

$cek = static function (string $nama, bool $kondisi) use (&$gagal): void {
    if ($kondisi) {
        echo "PASS  " . $nama . "\n";
        return;
    }
    $gagal++;
    echo "FAIL  " . $nama . "\n";
};

$cek('keterlambatan tepat waktu', App\Services\DendaService::hitungKeterlambatan('2026-12-15', '2026-12-15') === 0);
$cek('keterlambatan tiga hari', App\Services\DendaService::hitungKeterlambatan('2026-12-12', '2026-12-15') === 3);
$cek('nominal denda', App\Services\DendaService::hitungNominal(3, 1000) === 3000.0);
$cek('validasi jumlah', App\Core\Validation::positiveInt('2') && !App\Core\Validation::positiveInt('0'));
$cek('validasi tanggal', App\Core\Validation::date('2026-12-15') && !App\Core\Validation::date('2026-02-30'));

$suffix = bin2hex(random_bytes(4));
$idUser = null;
$idAnggota = null;
$idBuku = null;
$idBukuReservasi = null;

try {
    $idUser = $db->insert(
        'INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)',
        ['username' => 'uji_' . $suffix, 'hash' => password_hash('rahasia123', PASSWORD_DEFAULT), 'role' => 'anggota']
    );
    $idAnggota = $db->insert(
        'INSERT INTO anggota (id_user, nomor_anggota, nama, email, no_hp, status, masa_berlaku)
         VALUES (:id_user, :nomor, :nama, :email, :no_hp, :status, :masa)',
        [
            'id_user' => $idUser,
            'nomor' => 'U-' . $suffix,
            'nama' => 'Anggota Uji',
            'email' => 'uji_' . $suffix . '@example.test',
            'no_hp' => '081200000009',
            'status' => 'aktif',
            'masa' => date('Y-m-d', strtotime('+1 year')),
        ]
    );
    $idBuku = $db->insert(
        'INSERT INTO buku (id_kategori, isbn, judul, pengarang, penerbit, tahun_terbit, stok, lokasi_rak)
         VALUES (1, :isbn, :judul, :pengarang, :penerbit, :tahun, 2, :rak)',
        [
            'isbn' => 'TEST-' . $suffix,
            'judul' => 'Buku Uji',
            'pengarang' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun' => (int) date('Y'),
            'rak' => 'T-01',
        ]
    );

    $hasil = App\Services\PeminjamanService::ajukan($idAnggota, $idBuku, 1);
    $cek('peminjaman berhasil', $hasil['success'] === true);
    $idPeminjaman = (int) ($hasil['id_peminjaman'] ?? 0);
    $stok = (int) $db->fetchColumn('SELECT stok FROM buku WHERE id_buku = :id', ['id' => $idBuku]);
    $cek('stok berkurang', $stok === 1);

    $daftarAktif = App\Services\PengembalianService::daftarAktif();
    $aktifTercatat = false;
    foreach ($daftarAktif as $item) {
        if ((int) $item['id_peminjaman'] === $idPeminjaman) {
            $aktifTercatat = true;
            break;
        }
    }
    $cek('daftar peminjaman aktif memuat transaksi', $aktifTercatat);

    $ditolak = App\Services\PeminjamanService::ajukan($idAnggota, $idBuku, 2);
    $cek('stok tidak cukup ditolak', !$ditolak['success'] && str_contains($ditolak['message'], 'Stok tidak cukup'));
    $stok = (int) $db->fetchColumn('SELECT stok FROM buku WHERE id_buku = :id', ['id' => $idBuku]);
    $cek('stok tidak berubah saat ditolak', $stok === 1);

    $selesai = App\Services\PengembalianService::selesaikan($idPeminjaman, 1);
    $cek('pengembalian tepat waktu', $selesai['success'] === true);
    $stok = (int) $db->fetchColumn('SELECT stok FROM buku WHERE id_buku = :id', ['id' => $idBuku]);
    $cek('stok bertambah saat kembali', $stok === 2);

    $idTerlambat = $db->insert(
        'INSERT INTO peminjaman (id_anggota, id_petugas, tanggal_pinjam, tanggal_jatuh_tempo, status)
         VALUES (:id_anggota, 1, :pinjam, :tempo, :status)',
        [
            'id_anggota' => $idAnggota,
            'pinjam' => date('Y-m-d', strtotime('-20 days')),
            'tempo' => date('Y-m-d', strtotime('-10 days')),
            'status' => 'dipinjam',
        ]
    );
    $db->query(
        'INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES (:id, :buku, 1)',
        ['id' => $idTerlambat, 'buku' => $idBuku]
    );
    $dataTerlambat = $db->fetch('SELECT * FROM peminjaman WHERE id_peminjaman = :id', ['id' => $idTerlambat]);
    $hari = App\Services\PengembalianService::keterlambatan($dataTerlambat);
    $denda = App\Services\PengembalianService::pastikanDenda($idTerlambat, $hari);
    $nominalDenda = $denda === null ? 0.0 : (float) $denda['nominal'];
    $cek('denda terlambat tercatat', $nominalDenda === (float) ($hari * 1000));

    $tolakKembali = App\Services\PengembalianService::selesaikan($idTerlambat, 1);
    $cek('pengembalian ditolak sebelum denda lunas', $tolakKembali['success'] === false);
    $bayar = App\Services\PengembalianService::bayar((int) $denda['id_denda']);
    $cek('pembayaran denda', $bayar['success'] === true);
    $selesaiTerlambat = App\Services\PengembalianService::selesaikan($idTerlambat, 1);
    $cek('pengembalian terlambat setelah lunas', $selesaiTerlambat['success'] === true);

    $idBukuReservasi = $db->insert(
        'INSERT INTO buku (id_kategori, isbn, judul, pengarang, penerbit, tahun_terbit, stok, lokasi_rak)
         VALUES (1, :isbn, :judul, :pengarang, :penerbit, :tahun, 0, :rak)',
        [
            'isbn' => 'TEST-RES-' . $suffix,
            'judul' => 'Buku Reservasi Uji',
            'pengarang' => 'Penulis Uji',
            'penerbit' => 'Penerbit Uji',
            'tahun' => (int) date('Y'),
            'rak' => 'R-01',
        ]
    );
    $reservasi = App\Services\ReservasiService::pesan($idAnggota, $idBukuReservasi);
    $cek('reservasi dibuat', $reservasi['success'] === true);

    $daftarReservasi = App\Services\ReservasiService::daftarSemua('Anggota Uji', 'menunggu');
    $reservasiTercatat = false;
    foreach ($daftarReservasi as $item) {
        if ((int) $item['id_buku'] === $idBukuReservasi && $item['nama_anggota'] === 'Anggota Uji') {
            $reservasiTercatat = true;
            break;
        }
    }
    $cek('daftar reservasi petugas memuat anggota', $reservasiTercatat);
} finally {
    if ($idAnggota !== null) {
        $db->query('DELETE FROM peminjaman WHERE id_anggota = :id', ['id' => $idAnggota]);
        $db->query('DELETE FROM reservasi WHERE id_anggota = :id', ['id' => $idAnggota]);
    }
    if ($idBuku !== null) {
        $db->query('DELETE FROM buku WHERE id_buku = :id', ['id' => $idBuku]);
    }
    if ($idBukuReservasi !== null) {
        $db->query('DELETE FROM buku WHERE id_buku = :id', ['id' => $idBukuReservasi]);
    }
    if ($idAnggota !== null) {
        $db->query('DELETE FROM anggota WHERE id_anggota = :id', ['id' => $idAnggota]);
    }
    if ($idUser !== null) {
        $db->query('DELETE FROM users WHERE id_user = :id', ['id' => $idUser]);
    }
}

echo $gagal === 0 ? "Semua pengujian lulus.\n" : $gagal . " pengujian gagal.\n";
exit($gagal === 0 ? 0 : 1);
