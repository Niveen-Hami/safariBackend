<?php

namespace App\Models;

use App\Enums\Moderation;
use App\Models\Concerns\Moderated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory, Moderated;

    protected $guarded = ['id'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'status' => Moderation::class];
    }
}
