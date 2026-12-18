<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Core\View;
use App\Services\AturanService;
use App\Services\DendaService;
use App\Services\PeminjamanService;
use App\Services\PerpanjanganService;

final class PeminjamanController extends Controller
{
    public function create(string $id): void
    {
        $buku = App::db()->fetch(
            'SELECT b.*, k.nama AS kategori
             FROM buku b JOIN kategori k ON k.id_kategori = b.id_kategori
             WHERE b.id_buku = :id',
            ['id' => (int) $id]
        );
        if ($buku === null) {
            View::render('errors.404', ['title' => 'Buku tidak ditemukan']);
            exit;
        }

        $this->view('peminjaman.create', [
            'title' => 'Ajukan Peminjaman',
            'buku' => $buku,
            'aturan' => AturanService::ambil(),
            'jumlah' => 1,
            'errors' => [],
        ]);
    }

    public function show(string $id): void
    {
        $peminjaman = PeminjamanService::detail((int) $id);
        if ($peminjaman === null) {
            Response::status(404);
            View::render('errors.404', ['title' => 'Peminjaman tidak ditemukan']);
            exit;
        }
        if (Auth::hasRole(['anggota']) && (int) $peminjaman['id_anggota'] !== (int) Auth::idAnggota()) {
            Response::status(403);
            View::render('errors.403', ['title' => 'Akses ditolak', 'pesan' => 'Anda hanya dapat melihat peminjaman sendiri.']);
            exit;
        }

        $statusTampil = $peminjaman['status'];
        if ($peminjaman['status'] === 'dipinjam' && $peminjaman['tanggal_jatuh_tempo'] < date('Y-m-d')) {
            $statusTampil = 'terlambat';
        }

        $kembali = '/pengembalian';
        if (Auth::hasRole(['anggota'])) {
            $kembali = '/riwayat';
        } elseif (Auth::hasRole(['admin'])) {
            $kembali = '/laporan';
        }

        $bisaProses = Auth::hasRole(['petugas']) && in_array($peminjaman['status'], ['dipinjam', 'terlambat'], true);

        $this->view('peminjaman.show', [
            'title' => 'Detail Peminjaman',
            'peminjaman' => $peminjaman,
            'statusTampil' => $statusTampil,
            'hariTerlambat' => DendaService::hitungKeterlambatan($peminjaman['tanggal_jatuh_tempo'], date('Y-m-d')),
            'maksPerpanjang' => (int) AturanService::ambil()['maks_perpanjang'],
            'kembali' => $kembali,
            'bisaPerpanjang' => Auth::hasRole(['anggota']) && $peminjaman['status'] === 'dipinjam' && $statusTampil !== 'terlambat',
            'bisaProses' => $bisaProses,
            'bisaLihatBukti' => Auth::hasRole(['petugas']) && in_array($peminjaman['status'], ['dikembalikan', 'terlambat'], true) && $peminjaman['tanggal_kembali'] !== null,
        ]);
    }

    public function store(): void
    {
        $idBuku = (int) $this->input('id_buku', 0);
        $jumlah = (int) $this->input('jumlah', 0);
        $hasil = PeminjamanService::ajukan((int) Auth::idAnggota(), $idBuku, $jumlah);

        $this->flash($hasil['success'] ? 'success' : 'danger', $hasil['message']);
        $this->redirect($hasil['success'] ? '/riwayat' : '/peminjaman/ajukan/' . $idBuku);
    }

    public function renew(string $id): void
    {
        $hasil = PerpanjanganService::perpanjang((int) $id, (int) Auth::idAnggota());
        $this->flash($hasil['success'] ? 'success' : 'danger', $hasil['message']);
        $this->redirect('/riwayat');
    }
}
