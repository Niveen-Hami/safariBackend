<?php

namespace App\Models;

use App\Enums\Moderation;
use App\Models\Concerns\Moderated;
use App\Models\Concerns\StoresFile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** A photo or video from a visitor. */
class Contribution extends Model
{
    use HasFactory, Moderated, StoresFile;

    protected $guarded = ['id'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['status' => Moderation::class];
    }
}
