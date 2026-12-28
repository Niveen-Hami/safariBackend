<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $pages = collect(['home', 'map', 'destinations.index', 'governorates.index', 'experiences.index', 'businesses.index', 'businesses.create', 'about', 'contact'])
            ->map(fn (string $route) => [$route, [], null])
            ->concat(Governorate::active()->get()->map(fn ($item) => ['governorates.show', ['governorate' => $item], $item->updated_at]))
            ->concat(Destination::visible()->get()->map(fn ($item) => ['destinations.show', ['destination' => $item], $item->updated_at]))
            ->concat(Business::visible()->get()->map(fn ($item) => ['businesses.show', ['business' => $item], $item->updated_at]))
            ->concat(Experience::published()->get()->map(fn ($item) => ['experiences.show', ['experience' => $item], $item->updated_at]));

        return response()
            ->view('sitemap', ['pages' => $pages, 'locales' => config('locales.supported')])
            ->header('Content-Type', 'application/xml');
    }
}
