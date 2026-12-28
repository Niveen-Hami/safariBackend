<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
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
            'picks' => $places->where('on_homepage', true)->take(6)->values(),
            'experiences' => Experience::published()->with('media')->orderBy('sort')->limit(4)->get(),
            'month' => now('Asia/Baghdad')->month,
        ]);
    }
}
