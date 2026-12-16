<?php

namespace App\Core;

final class Response
{
    public static function redirect(string $path): void
    {
        $location = str_starts_with($path, 'http') ? $path : url($path);
        header('Location: ' . $location);
        exit;
    }

    public static function status(int $code): void
    {
        http_response_code($code);
    }

    public static function noCache(): void
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }
}
