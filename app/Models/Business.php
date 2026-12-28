<?php

namespace App\Models;

use App\Enums\PriceLevel;
use App\Enums\PublishStatus;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\HasVoices;
use App\Models\Concerns\Located;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksTranslations;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Business extends Model
{
    use HasFactory, HasMedia, HasTranslations, HasVoices, Located, Publishable, TracksTranslations;

    /** Phone numbers and hours go stale, so somebody looks again after this many months. */
    private const RECHECK_MONTHS = 6;

    protected $guarded = ['id'];

    public array $translatable = ['name', 'summary', 'description', 'address', 'opening_hours'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'price_level' => PriceLevel::class,
            'family_friendly' => 'boolean',
            'is_recommended' => 'boolean',
            'translation_status' => 'array',
            'status' => PublishStatus::class,
            'verified_at' => 'date',
        ];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(BusinessType::class, 'business_type_id');
    }

    /** Shown at these places whatever the distance. */
    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withPivotValue('is_hidden', false);
    }

    public function hiddenDestinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class)->withPivotValue('is_hidden', true);
    }

    public function stats(): HasMany
    {
        return $this->hasMany(BusinessStat::class);
    }

    #[Scope]
    protected function forCards(Builder $query): void
    {
        $query->with(['governorate', 'type', 'media'])->withRating();
    }

    /** Most visited in the last thirty days first. */
    #[Scope]
    protected function popular(Builder $query): void
    {
        $query
            ->withSum(['stats as views' => fn (Builder $query) => $query->where('day', '>=', today()->subDays(29)->toDateString())], 'views')
            ->orderByDesc('views')
            ->orderByDesc('is_recommended')
            ->orderBy('id');
    }

    #[Scope]
    protected function needsCheck(Builder $query): void
    {
        $query->published()->where(fn (Builder $query) => $query
            ->whereNull('verified_at')
            ->orWhere('verified_at', '<', today()->subMonths(self::RECHECK_MONTHS)));
    }

    public function requiredTranslations(): array
    {
        return ['name', 'summary'];
    }
}
