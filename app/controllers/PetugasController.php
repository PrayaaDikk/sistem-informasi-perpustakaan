<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Validation;
use App\Core\View;

final class PetugasController extends Controller
{
    public function index(): void
    {
        $cari = (string) Request::query('q', '');
        $parameter = [];
        $where = '';
        if ($cari !== '') {
            $where = 'WHERE p.nama LIKE :cari OR p.jabatan LIKE :cari OR u.username LIKE :cari';
            $parameter['cari'] = '%' . $cari . '%';
        }

        $this->view('petugas.index', [
            'title' => 'Petugas',
            'petugas' => App::db()->fetchAll(
                'SELECT p.*, u.username FROM petugas p JOIN users u ON u.id_user = p.id_user ' . $where . ' ORDER BY p.nama',
                $parameter
            ),
            'cari' => $cari,
        ]);
    }

    public function create(): void
    {
        $this->view('petugas.form', ['title' => 'Tambah Petugas', 'petugas' => [], 'errors' => [], 'mode' => 'tambah']);
    }

    public function store(): void
    {
        $data = $this->data();
        $errors = $this->validasi($data, null);
        if ($errors === []) {
            try {
                $idPetugas = App::db()->transaction(static function () use ($data): int {
                    $idUser = App::db()->insert(
                        'INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)',
                        [
                            'username' => $data['username'],
                            'hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                            'role' => 'petugas',
                        ]
                    );
                    return App::db()->insert(
                        'INSERT INTO petugas (id_user, nama, jabatan) VALUES (:id_user, :nama, :jabatan)',
                        ['id_user' => $idUser, 'nama' => $data['nama'], 'jabatan' => $data['jabatan']]
                    );
                });
                Audit::catat('petugas_ditambah', 'petugas', $idPetugas, $data['nama']);
                $this->flash('success', 'Berhasil. Petugas disimpan.');
                $this->redirect('/petugas');
                return;
            } catch (\Throwable $e) {
                $errors['umum'] = 'Galat: username sudah digunakan.';
            }
        }

        $this->view('petugas.form', ['title' => 'Tambah Petugas', 'petugas' => $data, 'errors' => $errors, 'mode' => 'tambah']);
    }

    public function edit(string $id): void
    {
        $petugas = $this->cari((int) $id);
        if ($petugas === null) {
            View::render('errors.404', ['title' => 'Petugas tidak ditemukan']);
            exit;
        }
        $this->view('petugas.form', ['title' => 'Ubah Petugas', 'petugas' => $petugas, 'errors' => [], 'mode' => 'ubah']);
    }

    public function update(string $id): void
    {
        $petugas = $this->cari((int) $id);
        if ($petugas === null) {
            View::render('errors.404', ['title' => 'Petugas tidak ditemukan']);
            exit;
        }

        $data = $this->data();
        $errors = $this->validasi($data, (int) $id);
        if ($errors !== []) {
            $this->view('petugas.form', [
                'title' => 'Ubah Petugas',
                'petugas' => array_merge($petugas, $data),
                'errors' => $errors,
                'mode' => 'ubah',
            ]);
            return;
        }

        try {
            App::db()->transaction(static function () use ($data, $petugas): void {
                $sql = 'UPDATE users SET username = :username';
                $parameter = ['username' => $data['username'], 'id' => (int) $petugas['id_user']];
                if ($data['password'] !== '') {
                    $sql .= ', password_hash = :hash';
                    $parameter['hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
                }
                $sql .= ' WHERE id_user = :id';
                App::db()->query($sql, $parameter);
                App::db()->query(
                    'UPDATE petugas SET nama = :nama, jabatan = :jabatan WHERE id_petugas = :id',
                    ['nama' => $data['nama'], 'jabatan' => $data['jabatan'], 'id' => (int) $petugas['id_petugas']]
                );
            });
            Audit::catat('petugas_diubah', 'petugas', (int) $id, $data['nama']);
            $this->flash('success', 'Berhasil. Petugas diperbarui.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Data gagal diperbarui.');
        }
        $this->redirect('/petugas');
    }

    public function destroy(string $id): void
    {
        try {
            App::db()->transaction(static function () use ($id): void {
                $petugas = App::db()->fetch('SELECT id_user FROM petugas WHERE id_petugas = :id', ['id' => (int) $id]);
                if ($petugas === null) {
                    throw new \RuntimeException('Petugas tidak ditemukan.');
                }
                if ((int) $petugas['id_user'] === (int) Auth::id()) {
                    throw new \RuntimeException('Akun sendiri tidak dapat dihapus.');
                }
                if ((int) App::db()->fetchColumn('SELECT COUNT(*) FROM peminjaman WHERE id_petugas = :id', ['id' => (int) $id]) > 0) {
                    throw new \RuntimeException('Petugas masih memiliki transaksi.');
                }
                App::db()->query('DELETE FROM petugas WHERE id_petugas = :id', ['id' => (int) $id]);
                App::db()->query('DELETE FROM users WHERE id_user = :id', ['id' => (int) $petugas['id_user']]);
            });
            Audit::catat('petugas_dihapus', 'petugas', (int) $id, 'Petugas dihapus');
            $this->flash('success', 'Berhasil. Petugas dihapus.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Petugas tidak dapat dihapus.');
        }
        $this->redirect('/petugas');
    }

    private function data(): array
    {
        return [
            'username' => (string) $this->input('username', ''),
            'password' => (string) $this->input('password', ''),
            'nama' => (string) $this->input('nama', ''),
            'jabatan' => (string) $this->input('jabatan', ''),
        ];
    }

    private function validasi(array $data, ?int $idPetugas): array
    {
        $errors = [];
        if (!Validation::lengthBetween($data['username'], 3, 50) || !preg_match('/^[A-Za-z0-9_.-]+$/', $data['username'])) {
            $errors['username'] = 'Galat: username 3–50 karakter.';
        }
        if (($idPetugas === null || $data['password'] !== '') && !Validation::lengthBetween($data['password'], 8, 100)) {
            $errors['password'] = 'Galat: kata sandi minimal 8 karakter.';
        }
        if (!Validation::required($data['nama'])) {
            $errors['nama'] = 'Galat: nama wajib diisi.';
        }
        if (!Validation::required($data['jabatan'])) {
            $errors['jabatan'] = 'Galat: jabatan wajib diisi.';
        }

        if ($errors === []) {
            $idUser = $idPetugas === null ? 0 : (int) ($this->cari($idPetugas)['id_user'] ?? 0);
            if ((int) App::db()->fetchColumn('SELECT COUNT(*) FROM users WHERE username = :username AND id_user <> :id', ['username' => $data['username'], 'id' => $idUser]) > 0) {
                $errors['username'] = 'Galat: username sudah digunakan.';
            }
        }

        return $errors;
    }

    private function cari(int $id): ?array
    {
        return App::db()->fetch(
            'SELECT p.*, u.username FROM petugas p JOIN users u ON u.id_user = p.id_user WHERE p.id_petugas = :id',
            ['id' => $id]
        );
    }
}
