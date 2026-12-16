<?php

namespace App\Core;

final class Validation
{
    public static function required(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    public static function int(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    public static function positiveInt(mixed $value): bool
    {
        return self::int($value) && (int) $value > 0;
    }

    public static function date(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }
        $parsed = \DateTime::createFromFormat('!Y-m-d', $value);
        return $parsed !== false && $parsed->format('Y-m-d') === $value;
    }

    public static function email(mixed $value): bool
    {
        return is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function oneOf(mixed $value, array $options): bool
    {
        return in_array($value, $options, true);
    }

    public static function lengthBetween(mixed $value, int $min, int $max): bool
    {
        if (!is_string($value)) {
            return false;
        }
        $length = mb_strlen($value);
        return $length >= $min && $length <= $max;
    }

    public static function decimal(mixed $value): bool
    {
        return is_numeric($value) && (float) $value >= 0;
    }
}
