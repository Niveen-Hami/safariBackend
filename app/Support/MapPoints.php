<?php

namespace App\Support;

use App\Models\Destination;
use Illuminate\Support\Collection;

/** What the map script needs to know about each place. */
class MapPoints
{
    /**
     * @param  iterable<Destination>  $destinations
     * @return Collection<int, array<string, mixed>>
     */
    public static function from(iterable $destinations): Collection
    {
        return collect($destinations)
            ->filter(fn (Destination $destination) => $destination->hasCoordinates())
            ->map(fn (Destination $destination) => [
                'id' => $destination->id,
                'lat' => $destination->latitude,
                'lng' => $destination->longitude,
                'name' => $destination->name,
                'summary' => $destination->summary,
                'governorate' => $destination->governorate->name,
                'categories' => $destination->categories->pluck('name')->join(' · '),
                'photo' => $destination->cover()?->thumb(),
                'notice' => $destination->currentNotice?->state->value,
                'noticeLabel' => $destination->currentNotice?->state->getLabel(),
                'url' => route('destinations.show', $destination),
                'directions' => route('destinations.directions', $destination),
            ])
            ->values();
    }
}
