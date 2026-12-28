<?php

namespace Database\Factories;

use App\Enums\PublishStatus;
use App\Models\Experience;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Experience> */
class ExperienceFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'title' => ['en' => fake()->sentence(4)],
            'summary' => ['en' => fake()->sentence()],
            'description' => ['en' => fake()->paragraph()],
            'duration_hours' => fake()->numberBetween(2, 48),
            'status' => PublishStatus::Published,
        ];
    }
}
