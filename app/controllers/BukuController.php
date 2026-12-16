<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Validation;
use App\Core\View;

final class BukuController extends Controller
{
    public function index(): void
    {
        $cari = (string) Request::query('q', '');
        $parameter = [];
        $where = '';
        if ($cari !== '') {
            $where = 'WHERE b.judul LIKE :cari OR b.pengarang LIKE :cari OR b.isbn LIKE :cari';
            $parameter['cari'] = '%' . $cari . '%';
        }

        $this->view('buku.index', [
            'title' => 'Buku',
            'buku' => App::db()->fetchAll(
                'SELECT b.*, k.nama AS kategori
                 FROM buku b JOIN kategori k ON k.id_kategori = b.id_kategori
                 ' . $where . '
                 ORDER BY b.judul',
                $parameter
            ),
            'cari' => $cari,
        ]);
    }

    public function create(): void
    {
        $this->view('buku.form', [
            'title' => 'Tambah Buku',
            'buku' => [],
            'kategori' => $this->kategori(),
            'errors' => [],
            'mode' => 'tambah',
        ]);
    }

    public function store(): void
    {
        $data = $this->data();
        $errors = $this->validasi($data);

        if ($errors === []) {
            try {
                $id = App::db()->insert(
                    'INSERT INTO buku (id_kategori, isbn, judul, pengarang, penerbit, tahun_terbit, stok, lokasi_rak)
                     VALUES (:id_kategori, :isbn, :judul, :pengarang, :penerbit, :tahun_terbit, :stok, :lokasi_rak)',
                    $data
                );
                Audit::catat('buku_ditambah', 'buku', $id, $data['judul']);
                $this->flash('success', 'Berhasil. Buku disimpan.');
                $this->redirect('/buku');
                return;
            } catch (\Throwable $e) {
                $errors['umum'] = 'Galat: buku gagal disimpan.';
            }
        }

        $this->view('buku.form', [
            'title' => 'Tambah Buku',
            'buku' => $data,
            'kategori' => $this->kategori(),
            'errors' => $errors,
            'mode' => 'tambah',
        ]);
    }

    public function edit(string $id): void
    {
        $buku = $this->cari((int) $id);
        if ($buku === null) {
            View::render('errors.404', ['title' => 'Buku tidak ditemukan']);
            exit;
        }
        $this->view('buku.form', [
            'title' => 'Ubah Buku',
            'buku' => $buku,
            'kategori' => $this->kategori(),
            'errors' => [],
            'mode' => 'ubah',
        ]);
    }

    public function update(string $id): void
    {
        $buku = $this->cari((int) $id);
        if ($buku === null) {
            View::render('errors.404', ['title' => 'Buku tidak ditemukan']);
            exit;
        }

        $data = $this->data();
        $errors = $this->validasi($data);
        if ($errors === []) {
            $data['id'] = (int) $id;
            App::db()->query(
                'UPDATE buku
                 SET id_kategori = :id_kategori, isbn = :isbn, judul = :judul,
                     pengarang = :pengarang, penerbit = :penerbit,
                     tahun_terbit = :tahun_terbit, stok = :stok, lokasi_rak = :lokasi_rak
                 WHERE id_buku = :id',
                $data
            );
            Audit::catat('buku_diubah', 'buku', (int) $id, $data['judul']);
            $this->flash('success', 'Berhasil. Buku diperbarui.');
            $this->redirect('/buku');
            return;
        }

        $this->view('buku.form', [
            'title' => 'Ubah Buku',
            'buku' => array_merge($buku, $data),
            'kategori' => $this->kategori(),
            'errors' => $errors,
            'mode' => 'ubah',
        ]);
    }

    public function destroy(string $id): void
    {
        try {
            App::db()->query('DELETE FROM buku WHERE id_buku = :id', ['id' => (int) $id]);
            Audit::catat('buku_dihapus', 'buku', (int) $id, 'Buku dihapus');
            $this->flash('success', 'Berhasil. Buku dihapus.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Buku tidak dapat dihapus karena masih digunakan.');
        }
        $this->redirect('/buku');
    }

    private function data(): array
    {
        return [
            'id_kategori' => (int) $this->input('id_kategori', 0),
            'isbn' => (string) $this->input('isbn', ''),
            'judul' => (string) $this->input('judul', ''),
            'pengarang' => (string) $this->input('pengarang', ''),
            'penerbit' => (string) $this->input('penerbit', ''),
            'tahun_terbit' => (int) $this->input('tahun_terbit', 0),
            'stok' => (int) $this->input('stok', 0),
            'lokasi_rak' => (string) $this->input('lokasi_rak', ''),
        ];
    }

    private function validasi(array $data): array
    {
        $errors = [];
        if (!Validation::positiveInt((string) $data['id_kategori'])) {
            $errors['id_kategori'] = 'Galat: kategori wajib dipilih.';
        }
        if (!Validation::required($data['isbn']) || !Validation::lengthBetween($data['isbn'], 1, 32)) {
            $errors['isbn'] = 'Galat: ISBN wajib diisi maksimal 32 karakter.';
        }
        if (!Validation::required($data['judul']) || !Validation::lengthBetween($data['judul'], 2, 255)) {
            $errors['judul'] = 'Galat: judul wajib diisi.';
        }
        if (!Validation::required($data['pengarang'])) {
            $errors['pengarang'] = 'Galat: pengarang wajib diisi.';
        }
        if (!Validation::required($data['penerbit'])) {
            $errors['penerbit'] = 'Galat: penerbit wajib diisi.';
        }
        if ($data['tahun_terbit'] < 1000 || $data['tahun_terbit'] > (int) date('Y') + 1) {
            $errors['tahun_terbit'] = 'Galat: tahun terbit tidak valid.';
        }
        if ($data['stok'] < 0) {
            $errors['stok'] = 'Galat: stok tidak boleh negatif.';
        }
        if (!Validation::required($data['lokasi_rak'])) {
            $errors['lokasi_rak'] = 'Galat: lokasi rak wajib diisi.';
        }
        return $errors;
    }

    private function kategori(): array
    {
        return App::db()->fetchAll('SELECT id_kategori, nama FROM kategori ORDER BY nama');
    }

    private function cari(int $id): ?array
    {
        return App::db()->fetch('SELECT * FROM buku WHERE id_buku = :id', ['id' => $id]);
    }
}
