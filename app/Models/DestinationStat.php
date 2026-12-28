<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class DestinationStat extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    /** @param 'views'|'directions' $column */
    public static function record(Destination $destination, string $column): void
    {
        self::upsert(
            [['destination_id' => $destination->id, 'day' => today()->toDateString(), $column => 1]],
            ['destination_id', 'day'],
            [$column => DB::raw("destination_stats.$column + 1")],
        );
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
