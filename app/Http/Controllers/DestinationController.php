<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\DestinationStat;
use App\Models\Governorate;
use App\Support\Distance;
use App\Support\PlaceFilters;
use App\Support\QrCode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = PlaceFilters::fromRequest($request);

        return view('destinations.index', [
            'filters' => $filters,
            'destinations' => $filters->apply(Destination::visible()->forCards())
                ->orderByDesc('on_homepage')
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

        $destination->load(['categories', 'amenities', 'media', 'currentNotice', 'experiences' => fn ($query) => $query->published()]);

        if (! $this->looksAutomated($request)) {
            DestinationStat::record($destination, 'views');
        }

        return view('destinations.show', [
            'destination' => $destination,
            'nearby' => $this->nearby($destination),
            'qr' => QrCode::svg(route('destinations.show', $destination)),
        ]);
    }

    public function directions(Request $request, Destination $destination): RedirectResponse
    {
        abort_unless($destination->isVisible(), 404);
        abort_unless($destination->hasCoordinates() || $destination->map_url, 404);

        if (! $this->looksAutomated($request)) {
            DestinationStat::record($destination, 'directions');
        }

        if (! $destination->hasCoordinates()) {
            return redirect()->away($destination->map_url);
        }

        $point = $destination->latitude.','.$destination->longitude;
        $onApple = preg_match('/iPhone|iPad|Macintosh/', (string) $request->userAgent());

        return redirect()->away($onApple
            ? "https://maps.apple.com/?daddr=$point"
            : "https://www.google.com/maps/dir/?api=1&destination=$point");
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

    private function looksAutomated(Request $request): bool
    {
        return ! $request->userAgent() || preg_match('/bot|crawl|spider|preview|curl/i', $request->userAgent());
    }
}
