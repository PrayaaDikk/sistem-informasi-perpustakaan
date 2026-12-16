<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;

final class DashboardController extends Controller
{
    public function index(): void
    {
        if (!Auth::check()) {
            Response::redirect('/masuk');
        }

        $tujuan = [
            'anggota' => '/katalog',
            'petugas' => '/pengembalian',
            'admin' => '/laporan',
        ];

        Response::redirect($tujuan[Auth::role()] ?? '/masuk');
    }
}
