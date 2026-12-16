<?php

namespace App\Core;

final class Auth
{
    private static ?array $user = null;

    public static function user(): ?array
    {
        if (self::$user !== null) {
            return self::$user;
        }
        $user = $_SESSION['user'] ?? null;
        self::$user = is_array($user) ? $user : null;
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function id(): ?int
    {
        $id = self::user()['id_user'] ?? null;
        return $id === null ? null : (int) $id;
    }

    public static function idAnggota(): ?int
    {
        $id = self::user()['id_anggota'] ?? null;
        return $id === null ? null : (int) $id;
    }

    public static function idPetugas(): ?int
    {
        $id = self::user()['id_petugas'] ?? null;
        return $id === null ? null : (int) $id;
    }

    public static function hasRole(array $roles): bool
    {
        return in_array(self::role(), $roles, true);
    }

    public static function attempt(string $username, string $password): bool
    {
        $user = App::db()->fetch(
            'SELECT u.id_user, u.username, u.password_hash, u.role,
                    COALESCE(a.nama, p.nama, u.username) AS nama,
                    a.id_anggota, p.id_petugas
             FROM users u
             LEFT JOIN anggota a ON a.id_user = u.id_user
             LEFT JOIN petugas p ON p.id_user = u.id_user
             WHERE u.username = :username
             LIMIT 1',
            ['username' => $username]
        );

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        unset($user['password_hash']);
        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id_user' => (int) $user['id_user'],
            'username' => $user['username'],
            'role' => $user['role'],
            'nama' => $user['nama'] ?? $user['username'],
            'id_anggota' => isset($user['id_anggota']) ? (int) $user['id_anggota'] : null,
            'id_petugas' => isset($user['id_petugas']) ? (int) $user['id_petugas'] : null,
        ];
        self::$user = $_SESSION['user'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        self::$user = null;
    }
}
