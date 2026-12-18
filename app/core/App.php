<?php

namespace App\Core;

final class App
{
    private static ?Database $db = null;

    private static array $config = [];

    public static function boot(array $config): void
    {
        self::$config = $config;
        date_default_timezone_set(self::config('timezone', 'Asia/Jakarta'));
        $database = self::config('database', []);
        $database['timezone'] = self::config('db_timezone', '+07:00');
        self::$db = new Database($database);
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        $value = self::$config;
        foreach (explode('.', $key) as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }

    public static function db(): Database
    {
        if (self::$db === null) {
            throw new \RuntimeException('Database belum diinisialisasi.');
        }
        return self::$db;
    }
}
