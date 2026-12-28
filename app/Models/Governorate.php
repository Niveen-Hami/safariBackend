<?php

namespace App\Models;

use App\Models\Concerns\HasMedia;
use App\Models\Concerns\TracksTranslations;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Governorate extends Model
{
    use HasFactory, HasMedia, HasTranslations, TracksTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['name', 'summary', 'description'];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'translation_status' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function businesses(): HasMany
    {
        return $this->hasMany(Business::class);
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function requiredTranslations(): array
    {
        return ['name', 'summary'];
    }
}
