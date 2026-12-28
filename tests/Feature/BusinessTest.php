<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Destination;
use App\Models\Review;
use App\Models\Setting;
use App\Support\Homepage;
use App\Support\Nearby;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_business_shows_up_at_the_places_close_to_it(): void
    {
        $falls = Destination::factory()->at(36.633, 44.444)->create();
        $near = Business::factory()->at(36.640, 44.450)->create();
        Business::factory()->at(36.640, 44.450)->draft()->create();
        Business::factory()->at(36.190, 44.010)->create();

        $this->assertEquals([$near->id], Nearby::businesses($falls)->pluck('id')->all());
        $this->assertEquals([$falls->id], Nearby::destinations($near)->pluck('id')->all());
        $this->get('/en/destinations/'.$falls->slug)->assertOk()->assertSee($near->name);
    }

    public function test_the_team_can_add_and_hide_businesses_by_hand(): void
    {
        $falls = Destination::factory()->at(36.633, 44.444)->create();
        $near = Business::factory()->at(36.640, 44.450)->create();
        $far = Business::factory()->at(36.190, 44.010)->create();
        $unmapped = Business::factory()->create();

        $falls->hiddenBusinesses()->attach($near);
        $falls->businesses()->attach([$far->id, $unmapped->id]);

        $this->assertEquals([$far->id, $unmapped->id], Nearby::businesses($falls)->pluck('id')->all());
        $this->assertCount(0, Nearby::destinations($near));
    }

    public function test_pages_open_in_every_language(): void
    {
        $business = Business::factory()->at(36.64, 44.45)->create(['phone' => '0750 000 0000', 'whatsapp' => '0750 000 0000', 'price_level' => 2, 'is_recommended' => true]);
        $draft = Business::factory()->draft()->create();

        foreach (['en', 'ar', 'ckb', 'kmr'] as $locale) {
            foreach (['businesses', 'businesses/new', 'businesses/'.$business->slug, 'map'] as $page) {
                $this->get("/$locale/$page")->assertOk()->assertDontSee('site.business.')->assertDontSee('site.offer.')->assertDontSee('site.voices.')->assertDontSee('site.report.');
            }
        }

        $this->get('/en/businesses/'.$business->slug)->assertSee('https://wa.me/9647500000000', false);
        $this->get('/en/businesses/'.$draft->slug)->assertNotFound();
    }

    public function test_the_list_can_be_filtered(): void
    {
        [$bakery, $hotel] = Business::factory()->count(2)->create();

        $this->get('/en/businesses?type='.$bakery->type->slug)->assertSee($bakery->name)->assertDontSee($hotel->name);
        $this->get('/en/businesses?governorate='.$hotel->governorate->slug)->assertSee($hotel->name)->assertDontSee($bakery->name);
        $this->get('/en/businesses?q='.urlencode($hotel->name))->assertSee($hotel->name)->assertDontSee($bakery->name);
    }

    public function test_the_homepage_ranks_businesses_by_recent_visits(): void
    {
        [$quiet, $busy, $old] = Business::factory()->count(3)->create();
        $quiet->stats()->create(['day' => today()->toDateString(), 'views' => 2]);
        $busy->stats()->create(['day' => today()->toDateString(), 'views' => 9]);
        $old->stats()->create(['day' => today()->subDays(60)->toDateString(), 'views' => 90]);

        $this->get('/en')->assertOk()->assertSeeInOrder(['Most visited businesses', $busy->name, $quiet->name, $old->name]);
    }

    public function test_a_visit_counts_once_a_day_per_visitor(): void
    {
        $business = Business::factory()->create();

        $this->get('/en/businesses/'.$business->slug);
        $this->get('/en/businesses/'.$business->slug);

        $this->assertEquals(1, $business->stats()->sum('views'));
    }

    public function test_a_new_section_lands_in_its_place_when_an_order_was_already_saved(): void
    {
        Setting::write('sections', [['key' => 'app', 'visible' => false], ['key' => 'picks', 'visible' => true], ['key' => 'ways', 'visible' => true]]);

        $keys = array_column(Homepage::sections(), 'key');

        $this->assertSame('businesses', $keys[array_search('picks', $keys, true) + 1]);
        $this->assertNotContains('app', Homepage::visibleSections());
    }

    public function test_only_approved_reviews_count_towards_the_rating(): void
    {
        $business = Business::factory()->create();
        Review::factory()->approved()->for($business, 'subject')->create(['rating' => 4]);
        Review::factory()->for($business, 'subject')->create(['rating' => 1]);

        $this->assertEquals(4, $business->loadRating()->rating);
        $this->get('/en/businesses/'.$business->slug)->assertSee('"reviewCount":1', false);
    }
}
