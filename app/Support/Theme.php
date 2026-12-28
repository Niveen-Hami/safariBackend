<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

/** Colours, logo and woven strips chosen in the admin panel. */
class Theme
{
    private const HEX = '/^#[0-9a-f]{6}$/i';

    private const LIGHT = '#ffffff';

    private const NIGHT = '#050505';

    /** Text and background that meet somewhere on the site. */
    private const PAIRS = [
        ['ink', 'page'], ['ink', 'panel'], ['button', 'page'], ['accent', 'dark'], ['accent', 'section'],
    ];

    /** @return array<string, string> */
    public static function defaults(): array
    {
        return config('theme.palettes.kilim') + config('theme.governorates');
    }

    /** @return array<string, string> */
    public static function colors(): array
    {
        return self::clean(Setting::read('colors', []));
    }

    /**
     * Unknown names and anything that is not a colour are replaced by the default.
     *
     * @param  array<string, mixed>  $colors
     * @return array<string, string>
     */
    public static function clean(array $colors): array
    {
        return collect(self::defaults())
            ->map(fn (string $default, string $name) => is_string($colors[$name] ?? null) && preg_match(self::HEX, $colors[$name])
                ? strtolower($colors[$name])
                : $default)
            ->all();
    }

    public static function css(): string
    {
        $colors = self::colors();
        $strips = Setting::read('strips', []);
        $root = '';
        $governorates = '';

        foreach (array_keys(config('theme.palettes.kilim')) as $name) {
            $root .= "--$name:$colors[$name];";
        }

        foreach (['dark', 'button', 'accent', 'section'] as $name) {
            $root .= "--on-$name:".self::textOn($colors[$name]).';';
        }

        foreach (array_keys(config('theme.governorates')) as $slug) {
            $governorates .= "[data-gov='$slug']{--gov:$colors[$slug];--on-gov:".self::textOn($colors[$slug]).';'.self::strip($strips[$slug] ?? null).'}';
        }

        return ':root{'.$root.self::strip($strips['main'] ?? null).'}'.$governorates;
    }

    public static function textOn(string $background): string
    {
        return self::contrast(self::LIGHT, $background) >= self::contrast(self::NIGHT, $background) ? self::LIGHT : self::NIGHT;
    }

    /**
     * Pairs that are too close to read, by the WCAG AA measure.
     *
     * @param  array<string, string>  $colors
     * @return list<array{string, string}>
     */
    public static function hardToRead(array $colors): array
    {
        $pairs = [...self::PAIRS, ...array_map(fn (string $slug) => [$slug, 'page'], array_keys(config('theme.governorates')))];

        return array_values(array_filter($pairs, fn (array $pair) => self::contrast($colors[$pair[0]], $colors[$pair[1]]) < 4.5));
    }

    public static function contrast(string $one, string $other): float
    {
        $light = [self::luminance($one), self::luminance($other)];

        return (max($light) + 0.05) / (min($light) + 0.05);
    }

    /** Address of an uploaded picture such as "logo" or "favicon". */
    public static function picture(string $key): ?string
    {
        $path = Setting::read($key);

        return $path ? Storage::disk('public')->url($path) : null;
    }

    private static function strip(?string $path): string
    {
        return $path ? "--strip:url('".Storage::disk('public')->url($path)."');" : '';
    }

    private static function luminance(string $hex): float
    {
        [$red, $green, $blue] = array_map(function (string $part) {
            $value = hexdec($part) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($hex, '#'), 2));

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }
}
