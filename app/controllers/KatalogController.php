<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Core\Request;
use App\Core\View;

final class KatalogController extends Controller
{
    public function index(): void
    {
        $cari = (string) Request::query('q', '');
        $halaman = max(1, (int) Request::query('page', 1));
        $perHalaman = (int) App::config('per_page', 10);
        $parameter = [];
        $where = '';

        if ($cari !== '') {
            $where = 'WHERE b.judul LIKE :cari OR b.pengarang LIKE :cari OR b.isbn LIKE :cari';
            $parameter['cari'] = '%' . $cari . '%';
        }

        $total = (int) App::db()->fetchColumn('SELECT COUNT(*) FROM buku b ' . $where, $parameter);
        $halamanAkhir = max(1, (int) ceil($total / $perHalaman));
        $halaman = min($halaman, $halamanAkhir);
        $offset = ($halaman - 1) * $perHalaman;

        $buku = App::db()->fetchAll(
            'SELECT b.*, k.nama AS kategori
             FROM buku b JOIN kategori k ON k.id_kategori = b.id_kategori
             ' . $where . '
             ORDER BY b.judul
             LIMIT ' . $perHalaman . ' OFFSET ' . $offset,
            $parameter
        );

        $this->view('katalog.index', [
            'title' => 'Katalog Buku',
            'buku' => $buku,
            'cari' => $cari,
            'halaman' => $halaman,
            'halamanAkhir' => $halamanAkhir,
            'total' => $total,
        ]);
    }

    public function show(string $id): void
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

        $this->view('katalog.show', ['title' => $buku['judul'], 'buku' => $buku]);
    }
}
