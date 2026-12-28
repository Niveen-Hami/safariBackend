<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Http\UploadedFile;

class UploadRules
{
    public const PHOTO_MB = 12;

    public const VIDEO_MB = 100;

    public const VIDEO_SECONDS = 60;

    private const MEGAPIXELS = 60;

    /** @return list<mixed> */
    public static function photo(): array
    {
        return ['bail', 'file', 'mimetypes:image/jpeg,image/png,image/webp', 'max:'.self::PHOTO_MB * 1024, self::readable()];
    }

    /** A small file can still unpack into more pixels than the server has memory for. */
    public static function readable(): Closure
    {
        return function (string $attribute, UploadedFile $file, Closure $fail) {
            $size = @getimagesize($file->getRealPath());

            if (! $size || self::MEGAPIXELS * 1_000_000 < $size[0] * $size[1] || ! @imagecreatefromstring($file->getContent())) {
                $fail(__('site.voices.errors.files'));
            }
        };
    }
}
