<?php

namespace App\Http\Requests;

use App\Support\Voices;
use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->is_active;
    }

    protected function getRedirectUrl(): string
    {
        return Voices::url(Voices::subject($this->route('kind'), $this->route('slug')));
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['rating.*' => __('site.voices.errors.rating'), 'body.*' => __('site.contact.errors.long')];
    }
}
