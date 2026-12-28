<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PlaceFilters
{
    public const SUITS = ['family', 'child', 'car', 'free'];

    /**
     * @param  list<string>  $types
     * @param  list<string>  $suits
     */
    public function __construct(
        public readonly string $search = '',
        public readonly string $governorate = '',
        public readonly array $types = [],
        public readonly array $suits = [],
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            search: mb_substr(trim(self::text($request->input('q'))), 0, 80),
            governorate: self::text($request->input('governorate')),
            types: self::strings($request->input('type')),
            suits: array_values(array_intersect(self::SUITS, self::strings($request->input('for')))),
        );
    }

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->search !== '', fn (Builder $query) => $query->named($this->search))
            ->when($this->governorate !== '', fn (Builder $query) => $query->whereRelation('governorate', 'slug', $this->governorate))
            ->when($this->types, fn (Builder $query) => $query->whereHas('categories', fn (Builder $query) => $query->whereIn('slug', $this->types)))
            ->when(in_array('family', $this->suits), fn (Builder $query) => $query->where('family_friendly', true))
            ->when(in_array('child', $this->suits), fn (Builder $query) => $query->where('child_friendly', true))
            ->when(in_array('car', $this->suits), fn (Builder $query) => $query->where('car_accessible', true))
            ->when(in_array('free', $this->suits), fn (Builder $query) => $query->where('entry_fee', 0));
    }

    public function any(): bool
    {
        return $this->search !== '' || $this->governorate !== '' || $this->types || $this->suits;
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    /** @return list<string> */
    private static function strings(mixed $value): array
    {
        return array_values(array_filter((array) $value, 'is_string'));
    }
}
