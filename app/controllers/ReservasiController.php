<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Services\ReservasiService;

final class ReservasiController extends Controller
{
    public function index(): void
    {
        if (Auth::hasRole(['petugas', 'admin'])) {
            $cari = (string) Request::query('q', '');
            $status = (string) Request::query('status', '');
            $this->view('reservasi.daftar', [
                'title' => 'Daftar Reservasi',
                'reservasi' => ReservasiService::daftarSemua($cari, $status),
                'cari' => $cari,
                'status' => $status,
            ]);
            return;
        }

        $this->view('reservasi.index', [
            'title' => 'Reservasi',
            'reservasi' => ReservasiService::daftar((int) Auth::idAnggota()),
        ]);
    }

    public function store(): void
    {
        $hasil = ReservasiService::pesan((int) Auth::idAnggota(), (int) $this->input('id_buku', 0));
        $this->flash($hasil['type'] ?? ($hasil['success'] ? 'success' : 'danger'), $hasil['message']);
        $this->redirect('/reservasi');
    }

    public function cancel(string $id): void
    {
        $hasil = ReservasiService::batalkan((int) $id, (int) Auth::idAnggota());
        $this->flash($hasil['type'] ?? ($hasil['success'] ? 'success' : 'danger'), $hasil['message']);
        $this->redirect('/reservasi');
    }
}
