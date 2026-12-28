<?php

namespace App\Support;

class Phone
{
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '94') && strlen($digits) >= 11) {
            return $digits;
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            return '94'.substr($digits, 1);
        }

        if (strlen($digits) === 9) {
            return '94'.$digits;
        }

        return $digits;
    }

    public static function display(?string $value): string
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return '';
        }

        if (str_starts_with($normalized, '94') && strlen($normalized) === 11) {
            return '+94 '.substr($normalized, 2, 2).' '.substr($normalized, 4, 3).' '.substr($normalized, 7);
        }

        return '+'.$normalized;
    }

    public static function isValidLkMobile(?string $value): bool
    {
        $normalized = self::normalize($value);

        return is_string($normalized) && preg_match('/^947\d{8}$/', $normalized) === 1;
    }
}
