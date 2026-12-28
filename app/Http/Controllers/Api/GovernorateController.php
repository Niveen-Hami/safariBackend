<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GovernorateResource;
use App\Models\Governorate;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GovernorateController extends Controller
{
    public function __invoke(): AnonymousResourceCollection
    {
        return GovernorateResource::collection(
            Governorate::active()->with('media')->withCount(['destinations' => fn ($query) => $query->published()])->get(),
        );
    }
}
