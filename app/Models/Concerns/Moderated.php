<?php

namespace App\Models\Concerns;

use App\Enums\Moderation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Sent in by a visitor and shown once somebody on the team has approved it. */
trait Moderated
{
    protected static function bootModerated(): void
    {
        static::deleting(fn (self $model) => $model->reports()->delete());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'subject');
    }

    #[Scope]
    protected function approved(Builder $query): void
    {
        $query->where($this->qualifyColumn('status'), Moderation::Approved);
    }

    #[Scope]
    protected function pending(Builder $query): void
    {
        $query->where($this->qualifyColumn('status'), Moderation::Pending);
    }

    public function approve(): void
    {
        $this->update(['status' => Moderation::Approved, 'reject_reason' => null]);
    }

    public function reject(string $reason): void
    {
        $this->update(['status' => Moderation::Rejected, 'reject_reason' => $reason]);
    }
}
