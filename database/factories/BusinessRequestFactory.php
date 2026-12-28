<?php

namespace Database\Factories;

use App\Models\BusinessRequest;
use App\Models\BusinessType;
use App\Models\Governorate;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<BusinessRequest> */
class BusinessRequestFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'business_name' => fake()->company(),
            'business_type_id' => BusinessType::factory(),
            'governorate_id' => Governorate::factory(),
            'description' => fake()->paragraph(),
            'contact_name' => fake()->name(),
            'phone' => '0750 000 0000',
            'locale' => 'en',
        ];
    }
}
