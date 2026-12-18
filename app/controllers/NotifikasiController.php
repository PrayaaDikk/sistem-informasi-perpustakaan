<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Services\NotifikasiService;

final class NotifikasiController extends Controller
{
    public function read(): void
    {
        NotifikasiService::tandaiDibaca((int) Auth::idAnggota());
        $this->redirect('/reservasi');
    }
}
