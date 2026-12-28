<?php

namespace App\Http\Requests;

use App\Support\Voices;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class ContributionRequest extends FormRequest
{
    /** How much one person can have waiting for approval. */
    private const WAITING = 20;

    public function authorize(): bool
    {
        return $this->user()->is_active && $this->user()->contributions()->pending()->count() < self::WAITING;
    }

    public static function isVideo(UploadedFile $file): bool
    {
        return str_starts_with((string) $file->getMimeType(), 'video/');
    }

    protected function getRedirectUrl(): string
    {
        return Voices::url(Voices::subject($this->route('kind'), $this->route('slug')));
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'files' => ['required', 'array', 'max:6'],
            'files.*' => Rule::forEach(fn (?UploadedFile $file) => $file && self::isVideo($file)
                ? ['file', 'mimetypes:video/mp4,video/webm,video/quicktime', 'max:'.UploadRules::VIDEO_MB * 1024]
                : UploadRules::photo()),
            'caption' => ['nullable', 'string', 'max:190'],
            'agree' => ['accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'files.*' => __('site.voices.errors.files'),
            'files.*.*' => __('site.voices.errors.files'),
            'caption.*' => __('site.contact.errors.long'),
            'agree.*' => __('site.voices.errors.agree'),
        ];
    }
}
