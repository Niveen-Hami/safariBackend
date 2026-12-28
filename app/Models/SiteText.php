<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class SiteText extends Model
{
    use HasTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['value'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('site-texts'));
        static::deleted(fn () => Cache::forget('site-texts'));
    }

    /** Edited text for a key, or the wording shipped in the language files. */
    public static function read(string $key): string
    {
        $texts = Cache::rememberForever(
            'site-texts',
            fn () => self::all()->mapWithKeys(fn (self $text) => [$text->key => $text->getTranslations('value')])->all(),
        );

        return ($texts[$key][app()->getLocale()] ?? null)
            ?: (__('content.'.$key) !== 'content.'.$key ? __('content.'.$key) : ($texts[$key]['en'] ?? ''));
    }
}
