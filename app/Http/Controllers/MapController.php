<?php

namespace App\Http\Controllers;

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
            'categories' => Category::usedBy($destinations),
        ]);
    }
}
