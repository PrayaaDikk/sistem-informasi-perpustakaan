<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Core\Validation;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth.login', ['title' => 'Masuk', 'errors' => [], 'username' => '']);
    }

    public function login(): void
    {
        $username = (string) $this->input('username', '');
        $password = (string) $this->input('password', '');
        $errors = [];

        if (!Validation::required($username) || !Validation::required($password)) {
            $errors['login'] = 'Ditolak. Nama pengguna dan kata sandi wajib diisi.';
        } elseif (!Auth::attempt($username, $password)) {
            $errors['login'] = 'Ditolak. Nama pengguna atau kata sandi salah.';
        }

        if ($errors !== []) {
            $this->view('auth.login', ['title' => 'Masuk', 'errors' => $errors, 'username' => $username]);
            return;
        }

        $this->flash('success', 'Berhasil. Anda masuk ke sistem.');
        Response::redirect('/');
    }

    public function registerForm(): void
    {
        $this->view('auth.register', ['title' => 'Daftar Anggota', 'errors' => []]);
    }

    public function register(): void
    {
        $data = [
            'username' => (string) $this->input('username', ''),
            'password' => (string) $this->input('password', ''),
            'konfirmasi' => (string) $this->input('konfirmasi', ''),
            'nama' => (string) $this->input('nama', ''),
            'email' => (string) $this->input('email', ''),
            'no_hp' => (string) $this->input('no_hp', ''),
        ];
        $errors = [];

        if (!Validation::lengthBetween($data['username'], 3, 50) || !preg_match('/^[A-Za-z0-9_.-]+$/', $data['username'])) {
            $errors['username'] = 'Galat: username 3–50 karakter, hanya huruf, angka, titik, garis bawah, dan tanda hubung.';
        }
        if (!Validation::lengthBetween($data['password'], 8, 100)) {
            $errors['password'] = 'Galat: kata sandi minimal 8 karakter.';
        }
        if ($data['konfirmasi'] !== $data['password']) {
            $errors['konfirmasi'] = 'Galat: konfirmasi kata sandi tidak sama.';
        }
        if (!Validation::required($data['nama']) || !Validation::lengthBetween($data['nama'], 2, 150)) {
            $errors['nama'] = 'Galat: nama wajib diisi.';
        }
        if (!Validation::email($data['email'])) {
            $errors['email'] = 'Galat: alamat email tidak valid.';
        }
        if (!Validation::required($data['no_hp']) || !Validation::lengthBetween($data['no_hp'], 6, 30)) {
            $errors['no_hp'] = 'Galat: nomor HP wajib diisi.';
        }

        if ($errors === []) {
            $sudah = App::db()->fetchColumn('SELECT COUNT(*) FROM users WHERE username = :username', ['username' => $data['username']]);
            if ($sudah > 0) {
                $errors['username'] = 'Galat: username sudah digunakan.';
            }
        }

        if ($errors !== []) {
            $this->view('auth.register', ['title' => 'Daftar Anggota', 'errors' => $errors, 'data' => $data]);
            return;
        }

        try {
            $idUser = App::db()->transaction(static function () use ($data): int {
                $idUser = App::db()->insert(
                    'INSERT INTO users (username, password_hash, role) VALUES (:username, :password_hash, :role)',
                    [
                        'username' => $data['username'],
                        'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                        'role' => 'anggota',
                    ]
                );
                $nomor = 'A-' . str_pad((string) $idUser, 3, '0', STR_PAD_LEFT);
                $idAnggota = App::db()->insert(
                    'INSERT INTO anggota (id_user, nomor_anggota, nama, email, no_hp, status, masa_berlaku)
                     VALUES (:id_user, :nomor, :nama, :email, :no_hp, :status, :masa_berlaku)',
                    [
                        'id_user' => $idUser,
                        'nomor' => $nomor,
                        'nama' => $data['nama'],
                        'email' => $data['email'],
                        'no_hp' => $data['no_hp'],
                        'status' => 'aktif',
                        'masa_berlaku' => date('Y-m-d', strtotime('+1 year')),
                    ]
                );
                Audit::catat('registrasi_anggota', 'anggota', $idAnggota, 'Nomor ' . $nomor);
                return $idUser;
            });

            $user = App::db()->fetch(
                'SELECT u.id_user, u.username, u.role, a.nama, a.id_anggota
                 FROM users u JOIN anggota a ON a.id_user = u.id_user
                 WHERE u.id_user = :id',
                ['id' => $idUser]
            );
            Auth::login($user);
            $this->flash('success', 'Berhasil. Akun anggota dibuat.');
            Response::redirect('/katalog');
        } catch (\Throwable $e) {
            $this->view('auth.register', [
                'title' => 'Daftar Anggota',
                'errors' => ['umum' => 'Ditolak. Registrasi gagal. Periksa kembali data Anda.'],
                'data' => $data,
            ]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        Response::redirect('/masuk');
    }
}
