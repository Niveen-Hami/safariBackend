<?php

namespace App\Http\Resources;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Destination */
class DestinationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'summary' => $this->summary,
            'description' => $this->description,
            'address' => $this->address,
            'governorate' => $this->governorate->slug,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'elevation' => $this->elevation,
            'entry_fee' => $this->entry_fee,
            'currency' => $this->currency,
            'season_months' => $this->season_months ?? [],
            'best_time' => $this->best_time,
            'opening_hours' => $this->opening_hours,
            'visit_minutes' => $this->visit_minutes,
            'road_type' => $this->road_type,
            'family_friendly' => $this->family_friendly,
            'child_friendly' => $this->child_friendly,
            'car_accessible' => $this->car_accessible,
            'visitor_notes' => $this->visitor_notes,
            'phone' => $this->phone,
            'website' => $this->website,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'amenities' => $this->whenLoaded('amenities', fn () => $this->amenities->map(fn ($amenity) => ['slug' => $amenity->slug, 'name' => $amenity->name])),
            'media' => MediaResource::collection($this->whenLoaded('media')),
            'notice' => $this->whenLoaded('currentNotice', fn () => $this->currentNotice ? [
                'state' => $this->currentNotice->state,
                'body' => $this->currentNotice->body,
                'ends_at' => $this->currentNotice->ends_at,
            ] : null),
            'updated_at' => $this->updated_at,
        ];
    }
}
