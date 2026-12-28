<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/** One row per subject and day. The table needs a unique index on both. */
trait CountsDaily
{
    /** @param 'views'|'directions' $column */
    public static function record(Model $subject, string $column): void
    {
        $key = $subject->getForeignKey();
        $table = (new self)->getTable();

        self::upsert(
            [[$key => $subject->getKey(), 'day' => today()->toDateString(), $column => 1]],
            [$key, 'day'],
            [$column => DB::raw("$table.$column + 1")],
        );
    }
}
