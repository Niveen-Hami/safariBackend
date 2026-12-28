<?php

namespace App\Models;

use App\Enums\PublishStatus;
use App\Enums\RoadType;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksTranslations;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Translatable\HasTranslations;

class Destination extends Model
{
    use HasFactory, HasMedia, HasTranslations, Publishable, TracksTranslations;

    protected $guarded = ['id'];

    public array $translatable = [
        'name', 'summary', 'description', 'address', 'best_time', 'opening_hours', 'visitor_notes',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $destination) {
            if ($destination->isPublished()) {
                $destination->published_at ??= now();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'season_months' => 'array',
            'translation_status' => 'array',
            'family_friendly' => 'boolean',
            'child_friendly' => 'boolean',
            'car_accessible' => 'boolean',
            'on_homepage' => 'boolean',
            'road_type' => RoadType::class,
            'status' => PublishStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->orderBy('sort');
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class)->orderBy('sort');
    }

    public function experiences(): BelongsToMany
    {
        return $this->belongsToMany(Experience::class);
    }

    public function notices(): HasMany
    {
        return $this->hasMany(Notice::class);
    }

    public function currentNotice(): HasOne
    {
        return $this->hasOne(Notice::class)->ofMany(
            ['starts_at' => 'max', 'id' => 'max'],
            fn (Builder $query) => $query->where('starts_at', '<=', now())->where('ends_at', '>', now()),
        );
    }

    public function stats(): HasMany
    {
        return $this->hasMany(DestinationStat::class);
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

    #[Scope]
    protected function inSeason(Builder $query, int $month): void
    {
        $query->whereJsonContains('season_months', $month);
    }

    #[Scope]
    protected function forCards(Builder $query): void
    {
        $query->with(['governorate', 'categories', 'media', 'currentNotice']);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function isFree(): bool
    {
        return $this->entry_fee === 0;
    }

    public function isVisible(): bool
    {
        return $this->isPublished() && $this->governorate->is_active;
    }

    public function requiredTranslations(): array
    {
        return ['name', 'summary', 'description'];
    }

    /**
     * What an editor still has to fill in, as translation keys under admin.gaps.
     *
     * @return list<string>
     */
    public function gaps(): array
    {
        $gaps = array_map(fn (string $locale) => 'text_'.$locale, $this->missingLocales());

        if (! $this->cover()) {
            $gaps[] = 'photo';
        }

        if (! $this->hasCoordinates()) {
            $gaps[] = 'coordinates';
        }

        if ($this->categories->isEmpty()) {
            $gaps[] = 'category';
        }

        if (blank($this->season_months)) {
            $gaps[] = 'season';
        }

        return $gaps;
    }

    public function completeness(): int
    {
        $checks = count(config('locales.supported')) + 4;

        return (int) round(100 * ($checks - count($this->gaps())) / $checks);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
