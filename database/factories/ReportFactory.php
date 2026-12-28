<?php

namespace Database\Factories;

use App\Enums\ReportReason;
use App\Models\Destination;
use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Report> */
class ReportFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'subject_type' => (new Destination)->getMorphClass(),
            'subject_id' => Destination::factory(),
            'reason' => ReportReason::Wrong,
        ];
    }
}
