<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
use App\Support\Homepage;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $places = Destination::visible()->forCards()->orderBy('id')->get();

        return view('home', [
            'governorates' => Governorate::active()
                ->withCount(['destinations' => fn ($query) => $query->published()])
                ->get(),
            'places' => $places,
            'picks' => Homepage::picks($places),
            'businesses' => Business::visible()->forCards()->popular()->limit(6)->get(),
            'experiences' => Experience::published()->with('media')->orderBy('sort')->limit(4)->get(),
            'sections' => Homepage::visibleSections(),
            'hero' => Homepage::hero(),
            'month' => now('Asia/Baghdad')->month,
        ]);
    }
}
