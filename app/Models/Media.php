<?php

namespace App\Models;

use App\Models\Concerns\StoresFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

class Media extends Model
{
    use HasTranslations, StoresFile;

    protected $guarded = ['id'];

    public array $translatable = ['alt'];

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    public function youtubeId(): ?string
    {
        preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([\w-]{11})~', (string) $this->url, $match);

        return $match[1] ?? null;
    }
}
