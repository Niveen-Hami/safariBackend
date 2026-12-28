<?php

namespace App\Models\Concerns;

use App\Models\Governorate;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A named place on the map that belongs to a governorate. Needs Publishable. */
trait Located
{
    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    /** Published, and in a governorate that is switched on. */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->published()->whereRelation('governorate', 'is_active', true);
    }

    /** Looks for the name in every language, whichever one is being read. */
    #[Scope]
    protected function named(Builder $query, string $term): void
    {
        $query->where(function (Builder $query) use ($term) {
            foreach (array_keys(config('locales.supported')) as $locale) {
                $query->orWhereLike("name->$locale", "%$term%");
            }
        });
    }

    public function isVisible(): bool
    {
        return $this->isPublished() && $this->governorate->is_active;
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
