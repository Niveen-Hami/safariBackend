<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CountsVisits;
use App\Models\Business;
use App\Models\BusinessType;
use App\Models\Governorate;
use App\Support\Nearby;
use App\Support\QrCode;
use App\Support\Voices;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    use CountsVisits;

    public function index(Request $request): View
    {
        $filters = [
            'q' => mb_substr(trim($request->string('q')), 0, 80),
            'type' => (string) $request->string('type'),
            'governorate' => (string) $request->string('governorate'),
        ];

        return view('businesses.index', [
            'filters' => $filters,
            'businesses' => Business::visible()->forCards()->popular()
                ->when($filters['q'] !== '', fn (Builder $query) => $query->named($filters['q']))
                ->when($filters['type'] !== '', fn (Builder $query) => $query->whereRelation('type', 'slug', $filters['type']))
                ->when($filters['governorate'] !== '', fn (Builder $query) => $query->whereRelation('governorate', 'slug', $filters['governorate']))
                ->paginate(12)
                ->withQueryString(),
            'types' => BusinessType::active()->get(),
            'governorates' => Governorate::active()->get(),
        ]);
    }

    public function show(Request $request, Business $business): View
    {
        abort_unless($business->isVisible(), 404);

        $this->countOncePerDay($request, $business);

        return view('businesses.show', [
            'business' => $business->load(['type', 'governorate', 'media'])->loadRating(),
            'nearby' => Nearby::destinations($business)->take(3),
            'voices' => Voices::about($business, $request->user()),
            'qr' => QrCode::svg(route('businesses.show', $business)),
        ]);
    }

    public function directions(Request $request, Business $business): RedirectResponse
    {
        return $this->openDirections($request, $business);
    }

    /** The homepage ranks businesses by views, so reloading a page must not push it up. */
    private function countOncePerDay(Request $request, Business $business): void
    {
        $key = 'visited.'.$business->id;

        if ($request->session()->get($key) !== today()->toDateString()) {
            $request->session()->put($key, today()->toDateString());
            $this->count($request, $business, 'views');
        }
    }
}
