<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CountsVisits;
use App\Models\Business;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Governorate;
use App\Support\Distance;
use App\Support\Nearby;
use App\Support\PlaceFilters;
use App\Support\QrCode;
use App\Support\Voices;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    use CountsVisits;

    public function index(Request $request): View
    {
        $filters = PlaceFilters::fromRequest($request);

        return view('destinations.index', [
            'filters' => $filters,
            'destinations' => $filters->apply(Destination::visible()->forCards())
                ->orderBy('id')
                ->paginate(12)
                ->withQueryString(),
            'governorates' => Governorate::active()->get(),
            'categories' => Category::where('is_active', true)->orderBy('sort')->get(),
        ]);
    }

    public function show(Request $request, Destination $destination): View
    {
        abort_unless($destination->isVisible(), 404);

        $destination->load(['categories', 'amenities', 'media', 'currentNotice', 'experiences' => fn ($query) => $query->published()])->loadRating();

        $this->count($request, $destination, 'views');

        return view('destinations.show', [
            'destination' => $destination,
            'nearby' => $this->nearby($destination),
            'around' => Nearby::businesses($destination)->groupBy(fn (Business $business) => $business->type->group->value),
            'voices' => Voices::about($destination, $request->user()),
            'qr' => QrCode::svg(route('destinations.show', $destination)),
        ]);
    }

    public function directions(Request $request, Destination $destination): RedirectResponse
    {
        return $this->openDirections($request, $destination);
    }

    private function nearby(Destination $destination): iterable
    {
        if (! $destination->hasCoordinates()) {
            return [];
        }

        return Destination::visible()
            ->forCards()
            ->whereKeyNot($destination->id)
            ->whereNotNull(['latitude', 'longitude'])
            ->get()
            ->each(fn (Destination $other) => $other->setAttribute('km', Distance::between($destination, $other)))
            ->sortBy('km')
            ->take(3);
    }
}
