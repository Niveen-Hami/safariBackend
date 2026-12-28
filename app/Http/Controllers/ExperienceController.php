<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Support\MapPoints;
use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        return view('experiences.index', [
            'experiences' => Experience::published()
                ->with('media')
                ->withCount(['destinations' => fn ($query) => $query->visible()])
                ->orderBy('sort')
                ->get(),
        ]);
    }

    public function show(Experience $experience): View
    {
        abort_unless($experience->isPublished(), 404);

        $experience->load(['media', 'destinations' => fn ($query) => $query->visible()->forCards()]);

        return view('experiences.show', [
            'experience' => $experience,
            'points' => MapPoints::from($experience->destinations),
        ]);
    }
}
