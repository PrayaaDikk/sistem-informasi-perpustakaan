<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\LaporanService;

final class LaporanController extends Controller
{
    public function index(): void
    {
        $jenis = (string) Request::query('jenis', 'peminjaman');
        if (!in_array($jenis, ['peminjaman', 'denda', 'populer'], true)) {
            $jenis = 'peminjaman';
        }
        [$dari, $sampai] = LaporanService::rentang(Request::query('dari'), Request::query('sampai'));

        $data = match ($jenis) {
            'denda' => LaporanService::denda($dari, $sampai),
            'populer' => LaporanService::bukuPopuler($dari, $sampai),
            default => LaporanService::peminjaman($dari, $sampai),
        };

        $this->view('laporan.index', [
            'title' => 'Laporan',
            'jenis' => $jenis,
            'dari' => $dari,
            'sampai' => $sampai,
            'data' => $data,
        ]);
    }
}
