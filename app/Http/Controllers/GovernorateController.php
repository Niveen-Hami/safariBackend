<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Governorate;
use App\Support\MapPoints;
use Illuminate\Contracts\View\View;

class GovernorateController extends Controller
{
    public function index(): View
    {
        return view('governorates.index', [
            'governorates' => Governorate::active()
                ->with('media')
                ->withCount(['destinations' => fn ($query) => $query->published()])
                ->get(),
        ]);
    }

    public function show(Governorate $governorate): View
    {
        abort_unless($governorate->is_active, 404);

        $destinations = $governorate->destinations()->published()->forCards()->orderBy('id')->get();

        return view('map', [
            'governorate' => $governorate,
            'destinations' => $destinations,
            'points' => MapPoints::from($destinations),
            'businesses' => MapPoints::businesses($governorate->businesses()->published()->with(['governorate', 'type', 'media'])->get()),
            'categories' => Category::usedBy($destinations),
        ]);
    }
}
