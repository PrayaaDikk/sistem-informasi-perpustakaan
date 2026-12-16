<?php

namespace App\Controllers;

use App\Core\Audit;
use App\Core\Controller;
use App\Services\BackupService;

final class BackupController extends Controller
{
    public function index(): void
    {
        $this->view('backup.index', ['title' => 'Backup Data']);
    }

    public function download(): void
    {
        $sql = BackupService::sql();
        Audit::catat('backup_dibuat', 'backup', null, 'Backup data diunduh');

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . BackupService::namaFile() . '"');
        header('Content-Length: ' . strlen($sql));
        echo $sql;
        exit;
    }
}
