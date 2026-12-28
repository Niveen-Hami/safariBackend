<?php

namespace App\Models;

use App\Models\Concerns\CountsDaily;
use Illuminate\Database\Eloquent\Model;

class BusinessStat extends Model
{
    use CountsDaily;

    public $timestamps = false;

    protected $guarded = ['id'];
}
