<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Controller;

final class DendaController extends Controller
{
    public function index(): void
    {
        $this->view('denda.index', [
            'title' => 'Denda',
            'denda' => App::db()->fetchAll(
                'SELECT den.*, p.id_peminjaman, a.nama AS nama_anggota, b.judul
                 FROM denda den
                 JOIN peminjaman p ON p.id_peminjaman = den.id_peminjaman
                 JOIN anggota a ON a.id_anggota = p.id_anggota
                 JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
                 JOIN buku b ON b.id_buku = d.id_buku
                 ORDER BY den.id_denda DESC'
            ),
        ]);
    }

    public function pay(string $id): void
    {
        $idDenda = (int) $id;
        $denda = App::db()->fetch('SELECT status_bayar FROM denda WHERE id_denda = :id', ['id' => $idDenda]);
        if ($denda === null) {
            $this->flash('danger', 'Data tidak valid.');
        } elseif ($denda['status_bayar'] === 'lunas') {
            $this->flash('info', 'Info. Denda sudah lunas.');
        } else {
            App::db()->query(
                'UPDATE denda SET status_bayar = :status, tanggal_bayar = :tanggal_bayar WHERE id_denda = :id',
                ['status' => 'lunas', 'tanggal_bayar' => date('Y-m-d'), 'id' => $idDenda]
            );
            Audit::catat('denda_dibayar', 'denda', $idDenda, 'Pembayaran dicatat petugas');
            $this->flash('success', 'Berhasil. Pembayaran denda dicatat.');
        }
        $this->redirect('/denda');
    }
}
