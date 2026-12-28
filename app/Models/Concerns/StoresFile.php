<?php

namespace App\Models\Concerns;

use App\Support\PhotoStore;
use Illuminate\Support\Facades\Storage;

/** One photo or video on the public disk that comes and goes with its row. */
trait StoresFile
{
    protected static function bootStoresFile(): void
    {
        static::saving(function (self $model) {
            if ($model->kind === 'image' && $model->isDirty('path') && $model->path) {
                [$model->width, $model->height] = PhotoStore::dimensions($model->path);
            }
        });

        static::updated(function (self $model) {
            if ($model->wasChanged('path') && $model->getOriginal('path')) {
                PhotoStore::delete($model->getOriginal('path'));
            }
        });

        static::deleted(function (self $model) {
            if ($model->path) {
                PhotoStore::delete($model->path);
            }
        });
    }

    public function src(): ?string
    {
        return $this->path ? Storage::disk('public')->url($this->path) : $this->url;
    }

    public function thumb(): ?string
    {
        return $this->path ? Storage::disk('public')->url(PhotoStore::thumbPath($this->path)) : $this->url;
    }
}
