<?php

namespace App\Models;

use App\Models\Concerns\CountsDaily;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationStat extends Model
{
    use CountsDaily;

    public $timestamps = false;

    protected $guarded = ['id'];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
