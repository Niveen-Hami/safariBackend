<?php

namespace Database\Factories;

use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Governorate> */
class GovernorateFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'name' => ['en' => fake()->city()],
            'summary' => ['en' => fake()->sentence()],
            'latitude' => fake()->latitude(35, 37),
            'longitude' => fake()->longitude(42, 46),
        ];
    }
}
