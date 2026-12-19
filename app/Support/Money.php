<?php

namespace App\Support;

class Money
{
    public const SYMBOLS = [
        'EGP' => 'ج.م',
        'SAR' => 'ر.س',
        'AED' => 'د.إ',
        'USD' => '$',
        'EUR' => '€',
    ];

    public static function symbol(?string $code): string
    {
        $code = strtoupper((string) ($code ?: 'EGP'));

        return self::SYMBOLS[$code] ?? $code;
    }

    public static function format($amount, ?string $code = null): string
    {
        return number_format((float) $amount).' '.self::symbol($code);
    }
}
