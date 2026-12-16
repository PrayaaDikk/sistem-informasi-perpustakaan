<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;

final class RiwayatController extends Controller
{
    public function index(): void
    {
        $tab = (string) Request::query('tab', 'peminjaman');
        if (!in_array($tab, ['peminjaman', 'denda'], true)) {
            $tab = 'peminjaman';
        }

        $idAnggota = (int) Auth::idAnggota();
        $peminjaman = App::db()->fetchAll(
            'SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.tanggal_kembali,
                    p.status, p.jumlah_perpanjang, b.judul, b.isbn, d.jumlah,
                    den.id_denda, den.nominal, den.status_bayar
             FROM peminjaman p
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             LEFT JOIN denda den ON den.id_peminjaman = p.id_peminjaman
             WHERE p.id_anggota = :id
             ORDER BY p.tanggal_pinjam DESC, p.id_peminjaman DESC',
            ['id' => $idAnggota]
        );

        $denda = App::db()->fetchAll(
            'SELECT den.id_denda, den.jumlah_hari, den.nominal, den.status_bayar, den.tanggal_bayar,
                    p.id_peminjaman, p.tanggal_pinjam, b.judul
             FROM denda den
             JOIN peminjaman p ON p.id_peminjaman = den.id_peminjaman
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             WHERE p.id_anggota = :id
             ORDER BY den.id_denda DESC',
            ['id' => $idAnggota]
        );

        $aturan = App::db()->fetch('SELECT maks_perpanjang FROM aturan ORDER BY id_aturan LIMIT 1');

        $this->view('riwayat.index', [
            'title' => 'Riwayat & Denda',
            'tab' => $tab,
            'peminjaman' => $peminjaman,
            'denda' => $denda,
            'maksPerpanjang' => (int) ($aturan['maks_perpanjang'] ?? 0),
        ]);
    }
}
