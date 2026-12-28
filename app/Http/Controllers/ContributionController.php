<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContributionRequest;
use App\Models\Contribution;
use App\Support\PhotoStore;
use App\Support\Voices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContributionController extends Controller
{
    public function store(ContributionRequest $request, string $kind, string $slug): RedirectResponse
    {
        $subject = Voices::subject($kind, $slug);

        foreach ($request->file('files') as $file) {
            $isVideo = ContributionRequest::isVideo($file);

            $subject->contributions()->create([
                'user_id' => $request->user()->id,
                'kind' => $isVideo ? 'video' : 'image',
                'path' => $isVideo ? $file->store('visitors', 'public') : PhotoStore::put($file->getRealPath(), 'visitors'),
                'caption' => $request->validated('caption'),
            ]);
        }

        return redirect()->to(Voices::url($subject))->with('voices', __('site.voices.sent_files'));
    }

    public function destroy(Request $request, Contribution $contribution): RedirectResponse
    {
        abort_unless($contribution->user()->is($request->user()), 403);

        $contribution->delete();

        return redirect()->to(Voices::url($contribution->subject));
    }
}
