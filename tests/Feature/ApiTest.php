<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\Experience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_list_answers_with_data(): void
    {
        $destination = Destination::factory()->create();
        $experience = Experience::factory()->create();

        foreach (['governorates', 'categories', 'destinations', 'destinations/'.$destination->slug, 'experiences', 'experiences/'.$experience->slug] as $path) {
            $this->getJson('/api/v1/'.$path)->assertOk()->assertJsonStructure(['data']);
        }
    }

    public function test_the_language_is_chosen_with_lang(): void
    {
        $destination = Destination::factory()->create(['name' => ['en' => 'Lake Dukan', 'ckb' => 'دەریاچەی دووکان']]);

        $this->getJson("/api/v1/destinations/$destination->slug?lang=ckb")->assertJsonPath('data.name', 'دەریاچەی دووکان');
        $this->getJson("/api/v1/destinations/$destination->slug?lang=xx")->assertJsonPath('data.name', 'Lake Dukan');
    }

    public function test_drafts_are_left_out(): void
    {
        Destination::factory()->draft()->create();

        $this->getJson('/api/v1/destinations')->assertJsonCount(0, 'data');
    }

    public function test_the_api_is_read_only(): void
    {
        $this->postJson('/api/v1/destinations')->assertMethodNotAllowed();
    }
}
