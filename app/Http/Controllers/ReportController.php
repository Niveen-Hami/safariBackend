<?php

namespace App\Http\Controllers;

use App\Enums\ReportReason;
use App\Support\Voices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function __invoke(Request $request, string $kind, string $key): RedirectResponse
    {
        $subject = Voices::subject($kind, $key);

        $report = $request->validate([
            'reason' => ['required', Rule::enum(ReportReason::class)],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        if (! $request->filled('website')) {
            $subject->reports()->create($report);
        }

        return redirect()->to(Voices::url($subject))->with('voices', __('site.report.sent'));
    }
}
