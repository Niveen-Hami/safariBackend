<?php

namespace App\Models\Concerns;

use App\Models\Media;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasMedia
{
    protected static function bootHasMedia(): void
    {
        // one by one, so Media can remove its files as well
        static::deleting(fn (self $model) => $model->media()->get()->each->delete());
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable')->orderBy('sort')->orderBy('id');
    }

    public function cover(): ?Media
    {
        return $this->media->firstWhere('kind', 'image');
    }
}
