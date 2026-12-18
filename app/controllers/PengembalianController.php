<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Services\AturanService;
use App\Services\PengembalianService;

final class PengembalianController extends Controller
{
    public function index(): void
    {
        $cari = (string) Request::query('cari', '');
        $peminjaman = null;
        $hari = 0;

        if ($cari !== '') {
            $id = (int) $cari;
            $peminjaman = PengembalianService::cari($id);
            if ($peminjaman === null || !in_array($peminjaman['status_peminjaman'], ['dipinjam', 'terlambat'], true)) {
                $this->flash('danger', 'Data tidak valid.');
                $peminjaman = null;
            } else {
                $hari = PengembalianService::keterlambatan($peminjaman);
                PengembalianService::pastikanDenda($id, $hari);
                $peminjaman = PengembalianService::cari($id);
            }
        }

        $this->view('pengembalian.index', [
            'title' => 'Pengembalian',
            'cari' => $cari,
            'peminjaman' => $peminjaman,
            'daftar' => PengembalianService::daftarAktif(),
            'hari' => $hari,
            'tarif' => (float) AturanService::ambil()['tarif_denda_per_hari'],
        ]);
    }

    public function show(string $id): void
    {
        $data = PengembalianService::bukti((int) $id);
        if ($data === null) {
            Response::status(404);
            View::render('errors.404', ['title' => 'Pengembalian tidak ditemukan']);
            exit;
        }

        $this->view('pengembalian.show', [
            'title' => 'Detail Pengembalian',
            'data' => $data,
        ]);
    }

    public function pay(string $id): void
    {
        $idDenda = (int) $id;
        $denda = App::db()->fetch('SELECT id_peminjaman FROM denda WHERE id_denda = :id', ['id' => $idDenda]);
        $hasil = PengembalianService::bayar($idDenda);
        $this->flash($hasil['success'] ? 'success' : 'danger', $hasil['message']);
        $idPeminjaman = (int) ($denda['id_peminjaman'] ?? 0);
        $this->redirect('/pengembalian' . ($idPeminjaman > 0 ? '?cari=' . $idPeminjaman : ''));
    }

    public function complete(string $id): void
    {
        $idPeminjaman = (int) $id;
        $hasil = PengembalianService::selesaikan($idPeminjaman, (int) Auth::idPetugas());
        if ($hasil['success']) {
            $pesan = $hasil['message'];
            if (!empty($hasil['notifikasi'])) {
                $pesan .= ' Notifikasi dikirim ke pemesan pertama.';
            }
            $this->flash('success', $pesan);
            $this->redirect('/pengembalian/' . $idPeminjaman . '/bukti');
        }

        $this->flash('danger', $hasil['message']);
        $this->redirect('/pengembalian?cari=' . $idPeminjaman);
    }

    public function bukti(string $id): void
    {
        $data = PengembalianService::bukti((int) $id);
        if ($data === null) {
            View::render('errors.404', ['title' => 'Bukti tidak ditemukan']);
            exit;
        }
        $this->view('pengembalian.bukti', ['title' => 'Bukti Pengembalian', 'data' => $data]);
    }

    public function receipt(string $id): void
    {
        $data = PengembalianService::bukti((int) $id);
        if ($data === null) {
            View::render('errors.404', ['title' => 'Bukti tidak ditemukan']);
            exit;
        }
        $this->view('pengembalian.receipt', ['title' => 'Bukti Pengembalian', 'data' => $data], 'print');
    }
}
