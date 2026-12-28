<?php

namespace Database\Factories;

use App\Enums\NoticeState;
use App\Models\Destination;
use App\Models\Notice;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Notice> */
class NoticeFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'destination_id' => Destination::factory(),
            'state' => NoticeState::Busy,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addHours(3),
        ];
    }
}
