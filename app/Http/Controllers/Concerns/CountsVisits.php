<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Business;
use App\Models\BusinessStat;
use App\Models\Destination;
use App\Models\DestinationStat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait CountsVisits
{
    /** @param 'views'|'directions' $column */
    private function count(Request $request, Destination|Business $place, string $column): void
    {
        if (! $request->userAgent() || preg_match('/bot|crawl|spider|preview|curl/i', $request->userAgent())) {
            return;
        }

        $place instanceof Business ? BusinessStat::record($place, $column) : DestinationStat::record($place, $column);
    }

    private function openDirections(Request $request, Destination|Business $place): RedirectResponse
    {
        abort_unless($place->isVisible(), 404);
        abort_unless($place->hasCoordinates() || $place->map_url, 404);

        $this->count($request, $place, 'directions');

        if (! $place->hasCoordinates()) {
            return redirect()->away($place->map_url);
        }

        $point = $place->latitude.','.$place->longitude;
        $onApple = preg_match('/iPhone|iPad|Macintosh/', (string) $request->userAgent());

        return redirect()->away($onApple
            ? "https://maps.apple.com/?daddr=$point"
            : "https://www.google.com/maps/dir/?api=1&destination=$point");
    }
}
