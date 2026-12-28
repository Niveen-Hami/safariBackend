<?php

namespace Database\Factories;

use App\Enums\BusinessGroup;
use App\Models\BusinessType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BusinessType> */
class BusinessTypeFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'group' => BusinessGroup::Eat,
            'name' => ['en' => fake()->unique()->word()],
        ];
    }
}
