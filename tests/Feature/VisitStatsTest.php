<?php

namespace Tests\Feature;

use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitStatsTest extends TestCase
{
    use RefreshDatabase;

    private Destination $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->destination = Destination::factory()->at(36.63, 44.52)->create();
        $this->withHeader('User-Agent', 'Mozilla/5.0 (Android 15)');
    }

    public function test_views_and_directions_add_up_per_day(): void
    {
        $this->get('/en/destinations/'.$this->destination->slug);
        $this->get('/ar/destinations/'.$this->destination->slug);
        $this->get('/en/destinations/'.$this->destination->slug.'/directions');

        $this->assertDatabaseCount('destination_stats', 1);
        $this->assertDatabaseHas('destination_stats', ['destination_id' => $this->destination->id, 'views' => 2, 'directions' => 1]);
    }

    public function test_crawlers_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Googlebot/2.1')->get('/en/destinations/'.$this->destination->slug)->assertOk();

        $this->assertDatabaseEmpty('destination_stats');
    }

    public function test_directions_open_the_map_app_of_the_phone(): void
    {
        $url = '/en/destinations/'.$this->destination->slug.'/directions';

        $this->get($url)->assertRedirect('https://www.google.com/maps/dir/?api=1&destination=36.63,44.52');
        $this->withHeader('User-Agent', 'Mozilla/5.0 (iPhone)')->get($url)->assertRedirect('https://maps.apple.com/?daddr=36.63,44.52');
    }
}
