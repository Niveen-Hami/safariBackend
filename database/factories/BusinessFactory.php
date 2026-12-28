<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Business;
use App\Models\BusinessType;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Business> */
class BusinessFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'business_type_id' => BusinessType::factory(),
            'governorate_id' => Governorate::factory(),
            'slug' => fake()->unique()->slug(3),
            'name' => ['en' => fake()->unique()->company()],
            'summary' => ['en' => fake()->sentence()],
            'status' => PublishStatus::Published,
            'verified_at' => today(),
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
