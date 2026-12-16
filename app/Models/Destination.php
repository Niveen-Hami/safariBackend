<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'governorate_id',
        'name',
        'description',
        'image',
    ];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class);
    }
}