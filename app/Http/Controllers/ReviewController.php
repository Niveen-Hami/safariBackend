<?php

namespace App\Http\Controllers;

use App\Enums\Moderation;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Support\Voices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** One review per person and place; writing again replaces it and sends it back for approval. */
    public function store(ReviewRequest $request, string $kind, string $slug): RedirectResponse
    {
        $subject = Voices::subject($kind, $slug);

        $subject->reviews()->updateOrCreate(['user_id' => $request->user()->id], [
            ...$request->safe(['rating', 'body']),
            'locale' => app()->getLocale(),
            'status' => Moderation::Pending,
            'reject_reason' => null,
            'reply' => null,
        ]);

        return redirect()->to(Voices::url($subject))->with('voices', __('site.voices.sent'));
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        abort_unless($review->user()->is($request->user()), 403);

        $review->delete();

        return redirect()->to(Voices::url($review->subject));
    }
}
