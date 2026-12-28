<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DestinationResource;
use App\Models\Destination;
use App\Support\PlaceFilters;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DestinationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $destinations = PlaceFilters::fromRequest($request)
            ->apply(Destination::visible()->forCards())
            ->orderBy('id')
            ->paginate(50)
            ->withQueryString();

        return DestinationResource::collection($destinations);
    }

    public function show(Destination $destination): DestinationResource
    {
        abort_unless($destination->isVisible(), 404);

        return new DestinationResource(
            $destination->load(['governorate', 'categories', 'amenities', 'media', 'currentNotice']),
        );
    }
}
