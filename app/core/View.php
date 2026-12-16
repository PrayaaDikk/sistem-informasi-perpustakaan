<?php

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = null): void
    {
        if ($layout === null) {
            $layout = self::defaultLayout();
        }

        $defaults = [
            'title' => App::config('name', 'Perpustakaan'),
            'user' => Auth::user(),
            'flash' => Flash::get(),
            'csrf' => Csrf::token(),
            'errors' => [],
        ];
        $data = array_merge($defaults, $data);

        $content = self::capture(self::path($view), $data);
        extract($data);
        include self::path('layouts/' . $layout);
    }

    public static function partial(string $view, array $data = []): void
    {
        echo self::capture(self::path($view), $data);
    }

    private static function capture(string $path, array $data): string
    {
        extract($data);
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }

    private static function defaultLayout(): string
    {
        $role = Auth::role();
        if ($role === 'anggota') {
            return 'member';
        }
        if ($role === 'petugas' || $role === 'admin') {
            return 'staff';
        }
        return 'guest';
    }

    private static function path(string $view): string
    {
        $view = str_replace('..', '', $view);
        return dirname(__DIR__) . '/views/' . str_replace('.', '/', $view) . '.php';
    }
}
