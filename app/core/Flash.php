<?php

namespace App\Core;

final class Flash
{
    private const KEY = '_flash';

    public static function set(string $type, string $message): void
    {
        $_SESSION[self::KEY] = ['type' => $type, 'message' => $message];
    }

    public static function get(): ?array
    {
        $flash = $_SESSION[self::KEY] ?? null;
        unset($_SESSION[self::KEY]);
        return is_array($flash) ? $flash : null;
    }

    public static function peek(): ?array
    {
        $flash = $_SESSION[self::KEY] ?? null;
        return is_array($flash) ? $flash : null;
    }
}
