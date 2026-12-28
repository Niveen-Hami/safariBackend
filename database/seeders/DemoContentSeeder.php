<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Category;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
use App\Models\Setting;
use App\Support\PhotoStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Governorate::exists()) {
            $this->command?->warn('Content is already there, demo data skipped.');

            return;
        }

        $data = require __DIR__.'/data/places.php';

        foreach ($data['categories'] as $i => [$slug, $color, $name]) {
            Category::create(compact('slug', 'color', 'name') + ['sort' => $i]);
        }

        foreach ($data['amenities'] as $i => [$slug, $name]) {
            Amenity::create(compact('slug', 'name') + ['sort' => $i]);
        }

        foreach ($data['governorates'] as $i => $row) {
            $governorate = Governorate::create(
                collect($row)->except('photo')->all() + ['sort' => $i, 'translation_status' => ['en' => 'reviewed']],
            );
            $this->attachPhotos($governorate, [$row['photo']], $row['name']);
        }

        foreach ($data['destinations'] as $row) {
            $this->destination($row);
        }

        Setting::write('picks', collect($data['home'])->map(fn (string $slug) => Destination::firstWhere('slug', $slug)->id)->all());

        foreach ($data['experiences'] as $i => $row) {
            $experience = Experience::create([
                ...collect($row)->only(['slug', 'title', 'summary', 'description', 'packing', 'difficulty'])->all(),
                'duration_hours' => $row['duration'],
                'season_months' => $row['months'],
                'translation_status' => ['en' => 'reviewed'],
                'status' => 'published',
                'sort' => $i,
            ]);
            $experience->destinations()->attach(Destination::whereIn('slug', $row['stops'])->pluck('id'));
            $this->attachPhotos($experience, [$row['photo']], $row['title']);
        }

        Destination::firstWhere('slug', 'dukan-lake')->notices()->create([
            'state' => 'busy',
            'body' => [
                'en' => 'Riverside restaurants are full until evening.',
                'ar' => 'مطاعم النهر ممتلئة حتى المساء.',
                'ckb' => 'چێشتخانەکانی کەنار ڕووبار تا ئێوارە پڕن.',
                'kmr' => 'Xwaringehên li ber çem heta êvarê tije ne.',
            ],
            'starts_at' => now(),
            'ends_at' => now()->addDays(7),
        ]);
    }

    private function destination(array $row): void
    {
        $destination = Destination::create([
            ...collect($row)->only([
                'slug', 'name', 'summary', 'description', 'latitude', 'longitude',
                'elevation', 'entry_fee', 'visit_minutes', 'road_type',
            ])->all(),
            'governorate_id' => Governorate::where('slug', $row['governorate'])->value('id'),
            'visitor_notes' => $row['notes'] ?? null,
            'season_months' => $row['months'],
            'family_friendly' => $row['family'],
            'child_friendly' => $row['child'],
            'car_accessible' => $row['car'],
            'translation_status' => ['en' => 'reviewed'],
            'status' => 'published',
        ]);

        $destination->categories()->attach(Category::whereIn('slug', $row['categories'])->pluck('id'));
        $destination->amenities()->attach(Amenity::whereIn('slug', $row['amenities'])->pluck('id'));

        $this->attachPhotos($destination, $row['photos'], $row['name']);
    }

    private function attachPhotos(Model $owner, array $photos, array $alt): void
    {
        foreach ($photos as $i => $photo) {
            $owner->media()->create([
                'kind' => 'image',
                'path' => PhotoStore::put(__DIR__."/photos/$photo.jpg", 'demo'),
                'alt' => $alt,
                'sort' => $i,
            ]);
        }
    }
}
