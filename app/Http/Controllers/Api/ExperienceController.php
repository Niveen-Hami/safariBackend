<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExperienceResource;
use App\Models\Experience;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ExperienceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ExperienceResource::collection(Experience::published()->with('media')->orderBy('sort')->get());
    }

    public function show(Experience $experience): ExperienceResource
    {
        abort_unless($experience->isPublished(), 404);

        return new ExperienceResource(
            $experience->load(['media', 'destinations' => fn ($query) => $query->visible()->forCards()]),
        );
    }
}
