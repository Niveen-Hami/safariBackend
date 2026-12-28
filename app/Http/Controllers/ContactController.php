<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('contact');
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Bots fill in every field, including the one people can't see.
        if (! $request->filled('website')) {
            ContactMessage::create($request->safe(['name', 'email', 'message']) + ['locale' => app()->getLocale()]);
        }

        return redirect()->to(route('contact').'#form')->with('sent', true);
    }
}
