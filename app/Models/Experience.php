<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\PublishStatus;
use App\Models\Concerns\HasMedia;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

class Experience extends Model
{
    use HasFactory, HasMedia, HasTranslations, Publishable, TracksTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['title', 'summary', 'description', 'packing'];

    protected function casts(): array
    {
        return [
            'season_months' => 'array',
            'translation_status' => 'array',
            'difficulty' => Difficulty::class,
            'status' => PublishStatus::class,
        ];
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class);
    }

    public function requiredTranslations(): array
    {
        return ['title', 'summary', 'description'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
