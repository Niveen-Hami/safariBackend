<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\BusinessType;
use App\Models\Governorate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessSeeder extends Seeder
{
    public function run(): void
    {
        if (BusinessType::exists()) {
            $this->command?->warn('Businesses are already there, demo data skipped.');

            return;
        }

        $data = require __DIR__.'/data/businesses.php';

        foreach ($data['types'] as $sort => [$slug, $group, $name]) {
            BusinessType::create(compact('slug', 'group', 'name', 'sort'));
        }

        $visitors = collect(range(1, 3))->map(fn (int $n) => User::firstOrCreate(
            ['email' => "demo-visitor-$n@safari.test"],
            ['name' => "Demo $n", 'password' => Str::random(40)],
        ));

        foreach ($data['businesses'] as [$slug, $type, $governorate, $latitude, $longitude, $price, $name, $summary, $ratings]) {
            $business = Business::create([
                ...compact('slug', 'latitude', 'longitude', 'name', 'summary'),
                'business_type_id' => BusinessType::where('slug', $type)->value('id'),
                'governorate_id' => Governorate::where('slug', $governorate)->value('id'),
                'price_level' => $price,
                'phone' => '+964 000 000 0000',
                'translation_status' => ['en' => 'reviewed'],
                'status' => 'published',
                'verified_at' => today(),
            ]);

            foreach ($ratings as $i => $rating) {
                $business->reviews()->create([
                    'user_id' => $visitors[$i]->id, 'rating' => $rating, 'body' => 'Demo review.', 'locale' => 'en', 'status' => 'approved',
                ]);
            }
        }
    }
}
