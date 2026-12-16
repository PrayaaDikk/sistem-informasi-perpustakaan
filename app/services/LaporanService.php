<?php

namespace App\Services;

use App\Core\App;

final class LaporanService
{
    public static function rentang(?string $dari, ?string $sampai): array
    {
        $dari = is_string($dari) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari) ? $dari : date('Y-m-d', strtotime('-30 days'));
        $sampai = is_string($sampai) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai) ? $sampai : date('Y-m-d');
        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }
        return [$dari, $sampai];
    }

    public static function peminjaman(string $dari, string $sampai): array
    {
        return App::db()->fetchAll(
            'SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.tanggal_kembali, p.status,
                    a.nama AS nama_anggota, b.judul, d.jumlah
             FROM peminjaman p
             JOIN anggota a ON a.id_anggota = p.id_anggota
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             WHERE p.tanggal_pinjam BETWEEN :dari AND :sampai
             ORDER BY p.tanggal_pinjam DESC, p.id_peminjaman DESC',
            ['dari' => $dari, 'sampai' => $sampai]
        );
    }

    public static function denda(string $dari, string $sampai): array
    {
        return App::db()->fetchAll(
            'SELECT den.id_denda, den.jumlah_hari, den.nominal, den.status_bayar, den.tanggal_bayar,
                    p.id_peminjaman, a.nama AS nama_anggota, b.judul
             FROM denda den
             JOIN peminjaman p ON p.id_peminjaman = den.id_peminjaman
             JOIN anggota a ON a.id_anggota = p.id_anggota
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             WHERE COALESCE(den.tanggal_bayar, p.tanggal_pinjam) BETWEEN :dari AND :sampai
             ORDER BY COALESCE(den.tanggal_bayar, p.tanggal_pinjam) DESC',
            ['dari' => $dari, 'sampai' => $sampai]
        );
    }

    public static function bukuPopuler(string $dari, string $sampai): array
    {
        return App::db()->fetchAll(
            'SELECT b.id_buku, b.judul, b.pengarang, SUM(d.jumlah) AS total_pinjam, COUNT(DISTINCT p.id_peminjaman) AS transaksi
             FROM detail_peminjaman d
             JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             WHERE p.tanggal_pinjam BETWEEN :dari AND :sampai
             GROUP BY b.id_buku, b.judul, b.pengarang
             ORDER BY total_pinjam DESC, b.judul',
            ['dari' => $dari, 'sampai' => $sampai]
        );
    }
}
