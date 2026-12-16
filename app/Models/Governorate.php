<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Governorate extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name'
    ];

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }
}