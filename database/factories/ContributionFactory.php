<?php

namespace Database\Factories;

use App\Enums\Moderation;
use App\Models\Contribution;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Contribution> */
class ContributionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'subject_type' => (new Destination)->getMorphClass(),
            'subject_id' => Destination::factory(),
            'kind' => 'video',
            'path' => 'visitors/'.fake()->uuid().'.mp4',
            'status' => Moderation::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => Moderation::Approved]);
    }
}
