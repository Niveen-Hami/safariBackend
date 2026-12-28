<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    protected function getRedirectUrl(): string
    {
        return route('contact').'#form';
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'max' => __('site.contact.errors.long'),
            'name.*' => __('site.contact.errors.name'),
            'email.*' => __('site.contact.errors.email'),
            'message.*' => __('site.contact.errors.message'),
        ];
    }
}
