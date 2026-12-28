<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Throwable;

class MapLink
{
    private const SHORT_HOSTS = ['maps.app.goo.gl', 'goo.gl'];

    // The place itself (!3d!4d) is more exact than the centre of the view (@).
    private const PATTERNS = [
        '/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/',
        '/[?&](?:q|query|ll|destination|daddr)=(?:loc:)?(-?\d+\.\d+),\s*(-?\d+\.\d+)/',
        '/[?&]mlat=(-?\d+\.\d+)&mlon=(-?\d+\.\d+)/',
        '/@(-?\d+\.\d+),(-?\d+\.\d+)/',
        '~#map=\d+/(-?\d+\.\d+)/(-?\d+\.\d+)~',
    ];

    /** @return array{float, float}|null latitude, longitude */
    public static function coordinates(string $link): ?array
    {
        $link = trim($link);

        if (in_array(parse_url($link, PHP_URL_HOST), self::SHORT_HOSTS, true)) {
            $link = self::expand($link) ?? $link;
        }

        $link = urldecode($link);

        foreach (self::PATTERNS as $pattern) {
            if (preg_match($pattern, $link, $match) && abs($match[1]) <= 90 && abs($match[2]) <= 180) {
                return [(float) $match[1], (float) $match[2]];
            }
        }

        return null;
    }

    private static function expand(string $link): ?string
    {
        try {
            return Http::timeout(5)->withoutRedirecting()->get($link)->header('Location') ?: null;
        } catch (Throwable) {
            return null;
        }
    }
}
