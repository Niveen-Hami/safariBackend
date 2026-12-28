<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBusinessRequest extends FormRequest
{
    protected function getRedirectUrl(): string
    {
        return route('businesses.create').'#form';
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:120'],
            'business_type_id' => ['required', Rule::exists('business_types', 'id')->where('is_active', true)],
            'governorate_id' => ['required', Rule::exists('governorates', 'id')->where('is_active', true)],
            'destination_id' => ['nullable', Rule::exists('destinations', 'id')->where('status', 'published')],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'address' => ['nullable', 'string', 'max:190'],
            'map_url' => ['nullable', 'url:http,https', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'website' => ['nullable', 'url:http,https', 'max:190'],
            'contact_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^\+?[\d\s()-]{7,}$/'],
            'email' => ['nullable', 'email', 'max:190'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => UploadRules::photo(),
            'agree' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            '*.max' => __('site.contact.errors.long'),
            'business_name.*' => __('site.offer.errors.business_name'),
            'business_type_id.*' => __('site.offer.errors.choose'),
            'governorate_id.*' => __('site.offer.errors.choose'),
            'destination_id.*' => __('site.offer.errors.choose'),
            'description.*' => __('site.offer.errors.description'),
            'map_url.*' => __('site.offer.errors.link'),
            'latitude.*' => __('site.offer.errors.link'),
            'longitude.*' => __('site.offer.errors.link'),
            'website.*' => __('site.offer.errors.link'),
            'contact_name.*' => __('site.contact.errors.name'),
            'phone.*' => __('site.offer.errors.phone'),
            'email.*' => __('site.contact.errors.email'),
            'photos.max' => __('site.offer.errors.photos'),
            'photos.*' => __('site.offer.errors.photos'),
            'photos.*.*' => __('site.offer.errors.photos'),
            'agree.*' => __('site.voices.errors.agree'),
        ];
    }
}
