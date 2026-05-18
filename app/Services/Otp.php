<?php
declare(strict_types=1);

namespace App\Services;

final class Otp
{
    public static function numericCode(int $digits = 6): string
    {
        if ($digits < 4 || $digits > 10) {
            $digits = 6;
        }
        $min = (int)('1' . str_repeat('0', $digits - 1));
        $max = (int)str_repeat('9', $digits);
        return (string)random_int($min, $max);
    }

    public static function token(int $bytes = 32): string
    {
        if ($bytes < 16) {
            $bytes = 16;
        }
        return bin2hex(random_bytes($bytes));
    }

    public static function shortToken(int $length = 8): string
    {
        if ($length < 6) {
            $length = 6;
        }
        if ($length > 12) {
            $length = 12;
        }

        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $max = strlen($alphabet) - 1;
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= $alphabet[random_int(0, $max)];
        }
        return $out;
    }

    public static function expiresAt(string $relative = '+10 minutes'): string
    {
        return date('Y-m-d H:i:s', strtotime($relative));
    }
}
