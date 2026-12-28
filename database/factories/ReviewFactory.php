<?php

namespace Database\Factories;

use App\Enums\Moderation;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Review> */
class ReviewFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject_type' => (new Destination)->getMorphClass(),
            'subject_id' => Destination::factory(),
            'rating' => fake()->numberBetween(1, 5),
            'body' => fake()->sentence(),
            'locale' => 'en',
            'status' => Moderation::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => Moderation::Approved]);
    }
}
