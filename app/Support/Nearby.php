<?php

namespace App\Support;

use App\Models\Business;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Matches businesses and destinations by distance, with the exceptions set in the admin panel. */
class Nearby
{
    public const KILOMETRES = 15;

    /** @return Collection<int, Business> closest first, with "km" set where both positions are known */
    public static function businesses(Destination $destination): Collection
    {
        return self::around($destination, Business::visible()->forCards(), 'businesses', 'hiddenBusinesses');
    }

    /** @return Collection<int, Destination> */
    public static function destinations(Business $business): Collection
    {
        return self::around($business, Destination::visible()->forCards(), 'destinations', 'hiddenDestinations');
    }

    private static function around(Destination|Business $place, Builder $others, string $pinned, string $hidden): Collection
    {
        $pinnedIds = $place->{$pinned}()->allRelatedIds();

        return $others
            ->whereKeyNot($place->{$hidden}()->allRelatedIds())
            ->where(function (Builder $query) use ($place, $pinnedIds) {
                $query->whereKey($pinnedIds);

                if ($place->hasCoordinates()) {
                    $lat = self::KILOMETRES / 111;
                    $lng = $lat / cos(deg2rad($place->latitude));

                    $query->orWhere(fn (Builder $query) => $query
                        ->whereBetween('latitude', [$place->latitude - $lat, $place->latitude + $lat])
                        ->whereBetween('longitude', [$place->longitude - $lng, $place->longitude + $lng]));
                }
            })
            ->get()
            ->each(function (Destination|Business $other) use ($place) {
                if ($place->hasCoordinates() && $other->hasCoordinates()) {
                    $other->setAttribute('km', Distance::between($place, $other));
                }
            })
            ->filter(fn (Destination|Business $other) => $pinnedIds->contains($other->id) || $other->km <= self::KILOMETRES)
            ->sortBy(fn (Destination|Business $other) => $other->km ?? INF)
            ->values();
    }
}
