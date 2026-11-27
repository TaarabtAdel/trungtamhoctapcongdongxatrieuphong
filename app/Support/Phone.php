<?php

namespace App\Support;

final class Phone
{
    /** Chuẩn hóa về chuỗi số (bỏ khoảng trắng, dấu). */
    public static function digits(?string $value): string
    {
        $value = trim((string) $value);
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        // 849xxxxxxx → 09xxxxxxx
        if (str_starts_with($digits, '84') && strlen($digits) >= 11) {
            $digits = '0'.substr($digits, 2);
        }

        return $digits;
    }

    public static function looksLikePhone(?string $value): bool
    {
        $digits = self::digits($value);

        return strlen($digits) >= 9 && strlen($digits) <= 12;
    }

    public static function looksLikeEmail(?string $value): bool
    {
        return (bool) filter_var(trim((string) $value), FILTER_VALIDATE_EMAIL);
    }
}
