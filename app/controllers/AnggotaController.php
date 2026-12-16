<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Validation;
use App\Core\View;

final class AnggotaController extends Controller
{
    private const STATUS = ['aktif', 'diblokir', 'kedaluwarsa'];

    public function index(): void
    {
        $cari = (string) Request::query('q', '');
        $parameter = [];
        $where = '';
        if ($cari !== '') {
            $where = 'WHERE a.nama LIKE :cari OR a.nomor_anggota LIKE :cari OR a.email LIKE :cari';
            $parameter['cari'] = '%' . $cari . '%';
        }

        $this->view('anggota.index', [
            'title' => 'Anggota',
            'anggota' => App::db()->fetchAll(
                'SELECT a.*, u.username FROM anggota a JOIN users u ON u.id_user = a.id_user ' . $where . ' ORDER BY a.nama',
                $parameter
            ),
            'cari' => $cari,
        ]);
    }

    public function create(): void
    {
        $this->view('anggota.form', [
            'title' => 'Tambah Anggota',
            'anggota' => [],
            'errors' => [],
            'status' => self::STATUS,
            'mode' => 'tambah',
        ]);
    }

    public function store(): void
    {
        $data = $this->data();
        $errors = $this->validasi($data, null);

        if ($errors === []) {
            try {
                $idAnggota = App::db()->transaction(static function () use ($data): int {
                    $idUser = App::db()->insert(
                        'INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)',
                        [
                            'username' => $data['username'],
                            'hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                            'role' => 'anggota',
                        ]
                    );
                    return App::db()->insert(
                        'INSERT INTO anggota (id_user, nomor_anggota, nama, email, no_hp, status, masa_berlaku)
                         VALUES (:id_user, :nomor_anggota, :nama, :email, :no_hp, :status, :masa_berlaku)',
                        [
                            'id_user' => $idUser,
                            'nomor_anggota' => $data['nomor_anggota'],
                            'nama' => $data['nama'],
                            'email' => $data['email'],
                            'no_hp' => $data['no_hp'],
                            'status' => $data['status'],
                            'masa_berlaku' => $data['masa_berlaku'],
                        ]
                    );
                });
                Audit::catat('anggota_ditambah', 'anggota', $idAnggota, $data['nama']);
                $this->flash('success', 'Berhasil. Anggota disimpan.');
                $this->redirect('/anggota');
                return;
            } catch (\Throwable $e) {
                $errors['umum'] = 'Galat: username, nomor anggota, atau email sudah digunakan.';
            }
        }

        $this->view('anggota.form', [
            'title' => 'Tambah Anggota',
            'anggota' => $data,
            'errors' => $errors,
            'status' => self::STATUS,
            'mode' => 'tambah',
        ]);
    }

    public function edit(string $id): void
    {
        $anggota = $this->cari((int) $id);
        if ($anggota === null) {
            View::render('errors.404', ['title' => 'Anggota tidak ditemukan']);
            exit;
        }
        $this->view('anggota.form', [
            'title' => 'Ubah Anggota',
            'anggota' => $anggota,
            'errors' => [],
            'status' => self::STATUS,
            'mode' => 'ubah',
        ]);
    }

    public function update(string $id): void
    {
        $anggota = $this->cari((int) $id);
        if ($anggota === null) {
            View::render('errors.404', ['title' => 'Anggota tidak ditemukan']);
            exit;
        }

        $data = $this->data();
        $errors = $this->validasi($data, (int) $id);
        if ($errors !== []) {
            $this->view('anggota.form', [
                'title' => 'Ubah Anggota',
                'anggota' => array_merge($anggota, $data),
                'errors' => $errors,
                'status' => self::STATUS,
                'mode' => 'ubah',
            ]);
            return;
        }

        try {
            App::db()->transaction(static function () use ($data, $anggota): void {
                $sql = 'UPDATE users SET username = :username';
                $parameter = ['username' => $data['username'], 'id' => (int) $anggota['id_user']];
                if ($data['password'] !== '') {
                    $sql .= ', password_hash = :hash';
                    $parameter['hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
                }
                $sql .= ' WHERE id_user = :id';
                App::db()->query($sql, $parameter);

                App::db()->query(
                    'UPDATE anggota
                     SET nomor_anggota = :nomor_anggota, nama = :nama, email = :email,
                         no_hp = :no_hp, status = :status, masa_berlaku = :masa_berlaku
                     WHERE id_anggota = :id',
                    [
                        'nomor_anggota' => $data['nomor_anggota'],
                        'nama' => $data['nama'],
                        'email' => $data['email'],
                        'no_hp' => $data['no_hp'],
                        'status' => $data['status'],
                        'masa_berlaku' => $data['masa_berlaku'],
                        'id' => (int) $anggota['id_anggota'],
                    ]
                );
            });
            Audit::catat('anggota_diubah', 'anggota', (int) $id, $data['nama']);
            $this->flash('success', 'Berhasil. Anggota diperbarui.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Data gagal diperbarui.');
        }
        $this->redirect('/anggota');
    }

    public function destroy(string $id): void
    {
        try {
            App::db()->transaction(static function () use ($id): void {
                $anggota = App::db()->fetch('SELECT id_user FROM anggota WHERE id_anggota = :id', ['id' => (int) $id]);
                if ($anggota === null) {
                    throw new \RuntimeException('Anggota tidak ditemukan.');
                }
                $digunakan = (int) App::db()->fetchColumn(
                    'SELECT (SELECT COUNT(*) FROM peminjaman WHERE id_anggota = :id) + (SELECT COUNT(*) FROM reservasi WHERE id_anggota = :id)',
                    ['id' => (int) $id]
                );
                if ($digunakan > 0) {
                    throw new \RuntimeException('Anggota masih memiliki transaksi.');
                }
                App::db()->query('DELETE FROM anggota WHERE id_anggota = :id', ['id' => (int) $id]);
                App::db()->query('DELETE FROM users WHERE id_user = :id', ['id' => (int) $anggota['id_user']]);
            });
            Audit::catat('anggota_dihapus', 'anggota', (int) $id, 'Anggota dihapus');
            $this->flash('success', 'Berhasil. Anggota dihapus.');
        } catch (\Throwable $e) {
            $this->flash('danger', 'Ditolak. Anggota tidak dapat dihapus.');
        }
        $this->redirect('/anggota');
    }

    private function data(): array
    {
        return [
            'username' => (string) $this->input('username', ''),
            'password' => (string) $this->input('password', ''),
            'nomor_anggota' => (string) $this->input('nomor_anggota', ''),
            'nama' => (string) $this->input('nama', ''),
            'email' => (string) $this->input('email', ''),
            'no_hp' => (string) $this->input('no_hp', ''),
            'status' => (string) $this->input('status', 'aktif'),
            'masa_berlaku' => (string) $this->input('masa_berlaku', ''),
        ];
    }

    private function validasi(array $data, ?int $idAnggota): array
    {
        $errors = [];
        if (!Validation::lengthBetween($data['username'], 3, 50) || !preg_match('/^[A-Za-z0-9_.-]+$/', $data['username'])) {
            $errors['username'] = 'Galat: username 3–50 karakter.';
        }
        if ($idAnggota === null && !Validation::lengthBetween($data['password'], 8, 100)) {
            $errors['password'] = 'Galat: kata sandi minimal 8 karakter.';
        }
        if ($idAnggota !== null && $data['password'] !== '' && !Validation::lengthBetween($data['password'], 8, 100)) {
            $errors['password'] = 'Galat: kata sandi minimal 8 karakter.';
        }
        if (!Validation::required($data['nomor_anggota'])) {
            $errors['nomor_anggota'] = 'Galat: nomor anggota wajib diisi.';
        }
        if (!Validation::required($data['nama'])) {
            $errors['nama'] = 'Galat: nama wajib diisi.';
        }
        if (!Validation::email($data['email'])) {
            $errors['email'] = 'Galat: email tidak valid.';
        }
        if (!Validation::required($data['no_hp'])) {
            $errors['no_hp'] = 'Galat: no HP wajib diisi.';
        }
        if (!Validation::oneOf($data['status'], self::STATUS)) {
            $errors['status'] = 'Galat: status tidak valid.';
        }
        if (!Validation::date($data['masa_berlaku'])) {
            $errors['masa_berlaku'] = 'Galat: masa berlaku harus berupa tanggal.';
        }

        if ($errors === []) {
            $idUser = $idAnggota === null ? 0 : (int) ($this->cari($idAnggota)['id_user'] ?? 0);
            if ((int) App::db()->fetchColumn('SELECT COUNT(*) FROM users WHERE username = :username AND id_user <> :id', ['username' => $data['username'], 'id' => $idUser]) > 0) {
                $errors['username'] = 'Galat: username sudah digunakan.';
            }
            if ((int) App::db()->fetchColumn('SELECT COUNT(*) FROM anggota WHERE email = :email AND id_anggota <> :id', ['email' => $data['email'], 'id' => $idAnggota ?? 0]) > 0) {
                $errors['email'] = 'Galat: email sudah digunakan.';
            }
            if ((int) App::db()->fetchColumn('SELECT COUNT(*) FROM anggota WHERE nomor_anggota = :nomor AND id_anggota <> :id', ['nomor' => $data['nomor_anggota'], 'id' => $idAnggota ?? 0]) > 0) {
                $errors['nomor_anggota'] = 'Galat: nomor anggota sudah digunakan.';
            }
        }

        return $errors;
    }

    private function cari(int $id): ?array
    {
        return App::db()->fetch(
            'SELECT a.*, u.username FROM anggota a JOIN users u ON u.id_user = a.id_user WHERE a.id_anggota = :id',
            ['id' => $id]
        );
    }
}
