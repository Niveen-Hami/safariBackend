<?php

namespace App\Models\Concerns;

use App\Models\Contribution;
use App\Models\Report;
use App\Models\Review;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/** Visitors can review it, add photos and report mistakes. */
trait HasVoices
{
    protected static function bootHasVoices(): void
    {
        static::deleting(function (self $model) {
            $model->contributions()->get()->each->delete();
            $model->reviews()->get()->each->delete();
            $model->reports()->delete();
        });
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'subject');
    }

    public function contributions(): MorphMany
    {
        return $this->morphMany(Contribution::class, 'subject');
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'subject');
    }

    /** Adds "rating" (average) and "reviews_count", approved reviews only. */
    #[Scope]
    protected function withRating(Builder $query): void
    {
        $query
            ->withAvg(['reviews as rating' => fn (Builder $query) => $query->approved()], 'rating')
            ->withCount(['reviews' => fn (Builder $query) => $query->approved()]);
    }

    public function loadRating(): static
    {
        return $this
            ->loadAvg(['reviews as rating' => fn (Builder $query) => $query->approved()], 'rating')
            ->loadCount(['reviews' => fn (Builder $query) => $query->approved()]);
    }
}
