<?php

namespace App\Services;

use App\Core\App;
use App\Core\Audit;

final class PeminjamanService
{
    public static function ajukan(int $idAnggota, int $idBuku, int $jumlah): array
    {
        try {
            return App::db()->transaction(static function () use ($idAnggota, $idBuku, $jumlah): array {
                $aturan = AturanService::ambil(true);

                $anggota = App::db()->fetch(
                    'SELECT status, masa_berlaku FROM anggota WHERE id_anggota = :id_anggota FOR UPDATE',
                    ['id_anggota' => $idAnggota]
                );
                if ($anggota === null) {
                    return self::ditolak('Data anggota tidak ditemukan.');
                }
                if ($anggota['status'] !== 'aktif') {
                    return self::ditolak('Status keanggotaan Anda tidak aktif.');
                }
                if ($anggota['masa_berlaku'] < date('Y-m-d')) {
                    return self::ditolak('Masa berlaku keanggotaan sudah habis.');
                }
                if ($jumlah <= 0) {
                    return self::ditolak('Jumlah pinjam harus lebih dari 0.');
                }

                $aktif = (int) App::db()->fetchColumn(
                    'SELECT COALESCE(SUM(d.jumlah), 0)
                     FROM peminjaman p
                     JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
                     WHERE p.id_anggota = :id_anggota AND p.status IN (:dipinjam, :terlambat)',
                    ['id_anggota' => $idAnggota, 'dipinjam' => 'dipinjam', 'terlambat' => 'terlambat']
                );
                if ($aktif + $jumlah > (int) $aturan['maks_buku']) {
                    return self::ditolak('Jumlah melebihi batas maksimal pinjam.');
                }

                $buku = App::db()->fetch(
                    'SELECT id_buku, judul, stok FROM buku WHERE id_buku = :id_buku FOR UPDATE',
                    ['id_buku' => $idBuku]
                );
                if ($buku === null) {
                    return self::ditolak('Buku tidak ditemukan.');
                }
                if ((int) $buku['stok'] < $jumlah) {
                    return self::ditolak('Stok tidak cukup.');
                }

                $berhasil = App::db()->execute(
                    'UPDATE buku SET stok = stok - :jumlah_kurang
                     WHERE id_buku = :id_buku AND stok >= :jumlah_syarat',
                    ['jumlah_kurang' => $jumlah, 'jumlah_syarat' => $jumlah, 'id_buku' => $idBuku]
                );
                if ($berhasil === 0) {
                    return self::ditolak('Stok tidak cukup.');
                }

                $tanggalPinjam = date('Y-m-d');
                $jatuhTempo = date('Y-m-d', strtotime($tanggalPinjam . ' +' . (int) $aturan['lama_pinjam_hari'] . ' days'));

                $idPeminjaman = App::db()->insert(
                    'INSERT INTO peminjaman
                        (id_anggota, id_petugas, tanggal_pinjam, tanggal_jatuh_tempo, jumlah_perpanjang, status)
                     VALUES
                        (:id_anggota, NULL, :tanggal_pinjam, :tanggal_jatuh_tempo, 0, :status)',
                    [
                        'id_anggota' => $idAnggota,
                        'tanggal_pinjam' => $tanggalPinjam,
                        'tanggal_jatuh_tempo' => $jatuhTempo,
                        'status' => 'dipinjam',
                    ]
                );

                App::db()->query(
                    'INSERT INTO detail_peminjaman (id_peminjaman, id_buku, jumlah) VALUES (:id_peminjaman, :id_buku, :jumlah)',
                    ['id_peminjaman' => $idPeminjaman, 'id_buku' => $idBuku, 'jumlah' => $jumlah]
                );

                Audit::catat('peminjaman_dibuat', 'peminjaman', $idPeminjaman, 'Buku ' . $buku['judul'] . ' sebanyak ' . $jumlah);

                return [
                    'success' => true,
                    'message' => 'Berhasil. Peminjaman dicatat. Jatuh tempo: ' . tanggal_indonesia($jatuhTempo) . '.',
                    'id_peminjaman' => $idPeminjaman,
                    'tanggal_jatuh_tempo' => $jatuhTempo,
                ];
            });
        } catch (\Throwable $e) {
            return self::ditolak('Peminjaman gagal diproses. Silakan coba lagi.');
        }
    }

    public static function detail(int $id): ?array
    {
        return App::db()->fetch(
            'SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.tanggal_kembali,
                    p.jumlah_perpanjang, p.status,
                    a.id_anggota, a.nama AS nama_anggota, a.nomor_anggota,
                    b.id_buku, b.judul, b.isbn, b.lokasi_rak, d.jumlah,
                    pe.nama AS nama_petugas,
                    den.id_denda, den.jumlah_hari, den.nominal, den.status_bayar, den.tanggal_bayar
             FROM peminjaman p
             JOIN anggota a ON a.id_anggota = p.id_anggota
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             LEFT JOIN petugas pe ON pe.id_petugas = p.id_petugas
             LEFT JOIN denda den ON den.id_peminjaman = p.id_peminjaman
             WHERE p.id_peminjaman = :id
             LIMIT 1',
            ['id' => $id]
        );
    }

    private static function ditolak(string $alasan): array
    {
        return ['success' => false, 'message' => 'Ditolak. ' . $alasan];
    }
}
