<?php

namespace App\Support;

class Phone
{
    /**
     * Rapikan nomor HP Indonesia: "+62 812-3456-7890" menjadi "081234567890".
     */
    public static function normalize(?string $value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        if (str_starts_with($digits, '8')) {
            return '0' . $digits;
        }

        return $digits;
    }
}
