<?php

namespace App\Support;

class Phone
{
    private const IRAQ = '964';

    /** Digits with the country code, the way wa.me wants them. */
    public static function international(string $number): string
    {
        $digits = preg_replace('/\D/', '', $number);

        return match (true) {
            str_starts_with($digits, '00') => substr($digits, 2),
            str_starts_with($digits, '0') => self::IRAQ.substr($digits, 1),
            default => $digits,
        };
    }
}
