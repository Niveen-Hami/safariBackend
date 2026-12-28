<?php

namespace App\Http\Resources;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Media */
class MediaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'kind' => $this->kind,
            'url' => $this->path ? url($this->src()) : $this->src(),
            'thumb' => $this->kind === 'image' && $this->path ? url($this->thumb()) : null,
            'alt' => $this->alt,
            'credit' => $this->credit,
        ];
    }
}
