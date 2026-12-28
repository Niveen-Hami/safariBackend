<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompletenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_what_is_missing(): void
    {
        $destination = Destination::factory()->create(['latitude' => null, 'longitude' => null]);

        $this->assertSame(['text_ar', 'text_ckb', 'text_kmr', 'photo', 'coordinates', 'category', 'season'], $destination->gaps());
        $this->assertSame(13, $destination->completeness());
    }

    public function test_a_finished_place_reaches_one_hundred(): void
    {
        $all = fn (string $text) => array_fill_keys(['en', 'ar', 'ckb', 'kmr'], $text);
        $destination = Destination::factory()->hasAttached(Category::factory())->create([
            'name' => $all('Name'), 'summary' => $all('Summary'), 'description' => $all('Text'), 'season_months' => [4, 5],
        ]);
        $destination->media()->create(['kind' => 'image', 'url' => 'https://example.com/a.jpg']);

        $this->assertSame(100, $destination->fresh()->completeness());
    }
}
