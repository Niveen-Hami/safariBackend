<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Destination;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Destination> */
class DestinationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'governorate_id' => Governorate::factory(),
            'slug' => fake()->unique()->slug(3),
            'name' => ['en' => fake()->unique()->city()],
            'summary' => ['en' => fake()->sentence()],
            'description' => ['en' => fake()->paragraph()],
            'latitude' => fake()->latitude(35, 37),
            'longitude' => fake()->longitude(42, 46),
            'status' => PublishStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => PublishStatus::Draft]);
    }

    public function at(float $latitude, float $longitude): static
    {
        return $this->state(compact('latitude', 'longitude'));
    }
}
