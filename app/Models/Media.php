<?php

namespace App\Models;

use App\Support\PhotoStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Media extends Model
{
    use HasTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['alt'];

    protected static function booted(): void
    {
        static::saving(function (self $media) {
            if ($media->kind === 'image' && $media->isDirty('path') && $media->path) {
                [$media->width, $media->height] = PhotoStore::dimensions($media->path);
            }
        });

        static::updated(function (self $media) {
            if ($media->wasChanged('path') && $media->getOriginal('path')) {
                PhotoStore::delete($media->getOriginal('path'));
            }
        });

        static::deleted(function (self $media) {
            if ($media->path) {
                PhotoStore::delete($media->path);
            }
        });
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function src(): ?string
    {
        return $this->path ? Storage::disk('public')->url($this->path) : $this->url;
    }

    public function thumb(): ?string
    {
        return $this->path ? Storage::disk('public')->url(PhotoStore::thumbPath($this->path)) : $this->url;
    }

    public function youtubeId(): ?string
    {
        preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([\w-]{11})~', (string) $this->url, $match);

        return $match[1] ?? null;
    }
}
