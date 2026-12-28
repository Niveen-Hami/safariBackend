<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Keeps uploaded photos on the public disk as WebP: one full size, one thumbnail.
 */
class PhotoStore
{
    private const FULL = 1920;

    private const THUMB = 720;

    public static function put(string $sourceFile, string $folder): string
    {
        $image = @imagecreatefromstring(file_get_contents($sourceFile));

        if (! $image) {
            throw new RuntimeException('The uploaded file is not a readable image.');
        }

        $image = self::upright($image, $sourceFile);
        $path = $folder.'/'.Str::ulid()->toBase32().'.webp';

        self::write($image, $path, self::FULL, 84);
        self::write($image, self::thumbPath($path), self::THUMB, 78);

        return $path;
    }

    public static function thumbPath(string $path): string
    {
        return Str::replaceLast('.webp', '-thumb.webp', $path);
    }

    /** @return array{?int, ?int} */
    public static function dimensions(string $path): array
    {
        $size = Storage::disk('public')->exists($path)
            ? getimagesize(Storage::disk('public')->path($path))
            : false;

        return $size ? [$size[0], $size[1]] : [null, null];
    }

    public static function delete(string $path): void
    {
        Storage::disk('public')->delete(array_unique([$path, self::thumbPath($path)]));
    }

    private static function write(\GdImage $image, string $path, int $maxWidth, int $quality): void
    {
        if (imagesx($image) > $maxWidth) {
            $image = imagescale($image, $maxWidth, -1, IMG_BICUBIC);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, $quality);
        Storage::disk('public')->put($path, ob_get_clean());
    }

    /** Phones store portrait shots sideways and note the rotation in EXIF. */
    private static function upright(\GdImage $image, string $file): \GdImage
    {
        if (! function_exists('exif_read_data') || @exif_imagetype($file) !== IMAGETYPE_JPEG) {
            return $image;
        }

        $degrees = match (@exif_read_data($file)['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $degrees ? imagerotate($image, $degrees, 0) : $image;
    }
}
