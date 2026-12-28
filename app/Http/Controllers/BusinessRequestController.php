<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Models\BusinessRequest;
use App\Models\BusinessType;
use App\Models\Destination;
use App\Models\Governorate;
use App\Support\MapLink;
use App\Support\PhotoStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BusinessRequestController extends Controller
{
    public function create(): View
    {
        return view('businesses.create', [
            'types' => BusinessType::active()->get(),
            'governorates' => Governorate::active()->get(),
            'destinations' => Destination::visible()->orderBy('id')->get(),
        ]);
    }

    public function store(StoreBusinessRequest $request): RedirectResponse
    {
        // Bots fill in every field, including the one people can't see.
        if (! $request->filled('company')) {
            $this->keep($request);
        }

        return redirect()->to(route('businesses.create').'#form')->with('sent', true);
    }

    private function keep(StoreBusinessRequest $request): void
    {
        $details = $request->safe()->except(['photos', 'agree']);

        if (empty($details['latitude']) && ! empty($details['map_url'])) {
            [$details['latitude'], $details['longitude']] = MapLink::coordinates($details['map_url']) ?? [null, null];
        }

        $businessRequest = BusinessRequest::create($details + ['locale' => app()->getLocale()]);

        foreach ($request->file('photos', []) as $sort => $photo) {
            $businessRequest->media()->create([
                'kind' => 'image',
                'path' => PhotoStore::put($photo->getRealPath(), 'businesses'),
                'sort' => $sort,
            ]);
        }
    }
}
