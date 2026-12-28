<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasFactory, HasTranslations;

    protected $guarded = ['id'];

    public array $translatable = ['name'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(Destination::class);
    }

    /**
     * @param  iterable<Destination>  $destinations  with categories loaded
     * @return Collection<int, self>
     */
    public static function usedBy(iterable $destinations): Collection
    {
        return collect($destinations)
            ->flatMap(fn (Destination $destination) => $destination->categories)
            ->where('is_active', true)
            ->unique('id')
            ->sortBy('sort')
            ->values();
    }
}
