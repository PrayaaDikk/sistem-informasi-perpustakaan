<?php

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    if ($path === '') {
        return $base === '' ? '/' : $base;
    }
    return $base . '/' . ltrim($path, '/');
}

function old(string $key, string $default = ''): string
{
    $value = Request::input($key, $default);
    return e(is_scalar($value) ? (string) $value : $default);
}

function route_is(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $current = '/' . ltrim((string) $current, '/');
    $target = parse_url(url($path), PHP_URL_PATH) ?: '/';
    if ($current === $target) {
        return true;
    }
    return $path !== '/' && str_starts_with($current, rtrim($target, '/') . '/');
}

function tanggal_indonesia(?string $date, bool $long = false): string
{
    if ($date === null || $date === '') {
        return '—';
    }
    $parsed = DateTime::createFromFormat('!Y-m-d', $date);
    if ($parsed === false) {
        return e($date);
    }
    $short = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
    $full = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $month = (int) $parsed->format('n');
    return $parsed->format('j') . ' ' . ($long ? $full[$month] : $short[$month]) . ' ' . $parsed->format('Y');
}

function rupiah(mixed $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function badge(string $label, string $variant = 'netral'): string
{
    $allowed = ['netral', 'aksen', 'ok', 'warn', 'bad'];
    if (!in_array($variant, $allowed, true)) {
        $variant = 'netral';
    }
    return '<span class="badge badge--' . $variant . '"><span class="badge__titik" aria-hidden="true"></span>' . e($label) . '</span>';
}

function status_badge(?string $status): string
{
    $status = $status ?? '';
    $map = [
        'dipinjam' => ['Dipinjam', 'aksen'],
        'dikembalikan' => ['Dikembalikan', 'netral'],
        'terlambat' => ['Terlambat', 'bad'],
        'belum lunas' => ['Belum lunas', 'warn'],
        'lunas' => ['Lunas', 'ok'],
        'aktif' => ['Aktif', 'ok'],
        'diblokir' => ['Diblokir', 'bad'],
        'kedaluwarsa' => ['Kedaluwarsa', 'warn'],
        'menunggu' => ['Menunggu', 'warn'],
        'siap' => ['Siap diambil', 'aksen'],
        'dibatalkan' => ['Dibatalkan', 'netral'],
        'selesai' => ['Selesai', 'ok'],
    ];
    if (!isset($map[$status])) {
        return badge(ucfirst(str_replace(['_', '-'], ' ', $status)));
    }
    return badge($map[$status][0], $map[$status][1]);
}

function stok_badge(int $stok): string
{
    return $stok >= 1 ? badge('Tersedia (' . $stok . ')', 'ok') : badge('Habis', 'bad');
}

function csrf_field(): string
{
    return Csrf::field();
}

function auth_user(): ?array
{
    return Auth::user();
}
