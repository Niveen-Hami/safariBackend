<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\Destination;
use App\Support\MapPoints;
use Illuminate\Contracts\View\View;

class MapController extends Controller
{
    public function __invoke(): View
    {
        $destinations = Destination::visible()->forCards()->orderBy('id')->get();

        return view('map', [
            'governorate' => null,
            'destinations' => $destinations,
            'points' => MapPoints::from($destinations),
            'businesses' => MapPoints::businesses(Business::visible()->with(['governorate', 'type', 'media'])->get()),
            'categories' => Category::usedBy($destinations),
        ]);
    }
}
