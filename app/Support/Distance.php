<?php

namespace App\Support;

use App\Models\Destination;

class Distance
{
    /** Straight line, in kilometres. */
    public static function between(Destination $a, Destination $b): float
    {
        $lat = deg2rad($b->latitude - $a->latitude);
        $lng = deg2rad($b->longitude - $a->longitude);

        $h = sin($lat / 2) ** 2
            + cos(deg2rad($a->latitude)) * cos(deg2rad($b->latitude)) * sin($lng / 2) ** 2;

        return 2 * 6371 * asin(sqrt($h));
    }
}
