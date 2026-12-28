<?php

namespace App\Support;

/**
 * Hand-traced outlines for the picker on the front page.
 * They show where things are, they are not survey boundaries.
 */
class RegionMap
{
    public const WIDTH = 800;

    public const HEIGHT = 680;

    private const SHAPES = [
        'duhok' => [[42.38, 37.10], [42.55, 37.17], [42.72, 37.36], [42.98, 37.33], [43.25, 37.36], [43.52, 37.25], [43.8, 37.24], [44.0, 37.31], [44.02, 37.12], [43.9, 36.95], [43.74, 36.86], [43.6, 36.75], [43.4, 36.76], [43.2, 36.70], [42.96, 36.79], [42.75, 36.80], [42.55, 36.98]],
        'erbil' => [[44.0, 37.31], [44.25, 37.2], [44.42, 37.23], [44.6, 37.15], [44.77, 36.98], [44.86, 36.8], [45.05, 36.63], [45.0, 36.45], [44.86, 36.40], [44.75, 36.3], [44.68, 36.14], [44.55, 36.05], [44.5, 35.93], [44.4, 35.85], [44.2, 35.70], [44.0, 35.6], [43.8, 35.70], [43.6, 35.75], [43.47, 35.90], [43.4, 36.05], [43.56, 36.24], [43.7, 36.45], [43.62, 36.60], [43.6, 36.75], [43.74, 36.86], [43.9, 36.95], [44.02, 37.12]],
        'sulaymaniyah' => [[45.0, 36.45], [45.2, 36.40], [45.27, 36.22], [45.4, 36.0], [45.58, 36.01], [45.72, 35.90], [45.95, 35.82], [46.15, 35.76], [46.22, 35.64], [46.05, 35.55], [45.95, 35.4], [45.84, 35.31], [45.8, 35.2], [45.85, 35.05], [45.72, 34.90], [45.6, 34.75], [45.42, 34.72], [45.3, 34.6], [45.16, 34.70], [45.05, 34.85], [44.92, 35.02], [44.85, 35.2], [44.68, 35.34], [44.55, 35.5], [44.52, 35.70], [44.4, 35.85], [44.5, 35.93], [44.55, 36.05], [44.68, 36.14], [44.75, 36.3], [44.86, 36.40]],
        'halabja' => [[45.95, 35.4], [46.05, 35.47], [46.16, 35.44], [46.2, 35.25], [46.12, 35.08], [45.98, 35.09], [45.85, 35.05], [45.8, 35.2], [45.84, 35.31]],
    ];

    private const LABELS = [
        'duhok' => [43.18, 37.02], 'erbil' => [44.2, 36.42], 'sulaymaniyah' => [45.2, 35.55], 'halabja' => [46.0, 34.88],
    ];

    public static function outline(string $slug): ?string
    {
        if (! isset(self::SHAPES[$slug])) {
            return null;
        }

        $points = array_map(fn (array $point) => implode(' ', self::project($point[1], $point[0])), self::SHAPES[$slug]);

        return 'M'.implode('L', $points).'z';
    }

    /** @return array{float, float} */
    public static function label(string $slug): array
    {
        [$lng, $lat] = self::LABELS[$slug];

        return self::project($lat, $lng);
    }

    /** @return array{float, float} */
    public static function project(float $lat, float $lng): array
    {
        return [round(($lng - 42.25) * 195, 1), round((37.5 - $lat) * 236, 1)];
    }
}
