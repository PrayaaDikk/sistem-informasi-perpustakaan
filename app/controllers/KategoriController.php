<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Controller;
use App\Core\Validation;

final class KategoriController extends Controller
{
    public function index(): void
    {
        $this->view('kategori.index', [
            'title' => 'Kategori',
            'kategori' => App::db()->fetchAll(
                'SELECT k.id_kategori, k.nama, COUNT(b.id_buku) AS jumlah_buku
                 FROM kategori k LEFT JOIN buku b ON b.id_kategori = k.id_kategori
                 GROUP BY k.id_kategori, k.nama
                 ORDER BY k.nama'
            ),
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $nama = (string) $this->input('nama', '');
        if (!Validation::required($nama) || !Validation::lengthBetween($nama, 2, 100)) {
            $this->flash('danger', 'Ditolak. Nama kategori wajib diisi.');
            $this->redirect('/kategori');
            return;
        }

        try {
            $id = App::db()->insert('INSERT INTO kategori (nama) VALUES (:nama)', ['nama' => $nama]);
            Audit::catat('kategori_ditambah', 'kategori', $id, $nama);
            $this->flash('success', 'Berhasil. Kategori disimpan.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Nama kategori sudah digunakan.');
        }
        $this->redirect('/kategori');
    }

    public function update(string $id): void
    {
        $nama = (string) $this->input('nama', '');
        if (!Validation::required($nama) || !Validation::lengthBetween($nama, 2, 100)) {
            $this->flash('danger', 'Ditolak. Nama kategori wajib diisi.');
            $this->redirect('/kategori');
            return;
        }

        try {
            App::db()->query('UPDATE kategori SET nama = :nama WHERE id_kategori = :id', ['nama' => $nama, 'id' => (int) $id]);
            Audit::catat('kategori_diubah', 'kategori', (int) $id, $nama);
            $this->flash('success', 'Berhasil. Kategori diperbarui.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Nama kategori sudah digunakan.');
        }
        $this->redirect('/kategori');
    }

    public function destroy(string $id): void
    {
        try {
            App::db()->query('DELETE FROM kategori WHERE id_kategori = :id', ['id' => (int) $id]);
            Audit::catat('kategori_dihapus', 'kategori', (int) $id, 'Kategori dihapus');
            $this->flash('success', 'Berhasil. Kategori dihapus.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Kategori masih memiliki buku.');
        }
        $this->redirect('/kategori');
    }
}
