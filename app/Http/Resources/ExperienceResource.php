<?php

namespace App\Http\Resources;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Experience */
class ExperienceResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'summary' => $this->summary,
            'description' => $this->description,
            'packing' => $this->packing,
            'duration_hours' => $this->duration_hours,
            'difficulty' => $this->difficulty,
            'season_months' => $this->season_months ?? [],
            'media' => MediaResource::collection($this->whenLoaded('media')),
            'destinations' => DestinationResource::collection($this->whenLoaded('destinations')),
        ];
    }
}
