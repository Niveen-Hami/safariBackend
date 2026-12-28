<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
use App\Models\Notice;
use App\Models\SiteText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_root_leads_to_english(): void
    {
        $this->get('/')->assertRedirect('/en');
    }

    /** @return array<string, array{string, string}> */
    public static function languages(): array
    {
        return ['English' => ['en', 'ltr'], 'Arabic' => ['ar', 'rtl'], 'Sorani' => ['ckb', 'rtl'], 'Kurmanji' => ['kmr', 'ltr']];
    }

    #[DataProvider('languages')]
    public function test_every_page_opens_in_every_language(string $locale, string $direction): void
    {
        $destination = Destination::factory()->for(Governorate::factory()->create(['slug' => 'erbil']))->create();
        $experience = Experience::factory()->hasAttached($destination)->create();

        $pages = ['', '/map', '/governorates', '/governorates/erbil', '/destinations', '/destinations/'.$destination->slug,
            '/experiences', '/experiences/'.$experience->slug, '/about', '/contact'];

        foreach ($pages as $page) {
            $this->get("/$locale$page")
                ->assertOk()
                ->assertSee('<html lang="'.$locale.'" dir="'.$direction.'">', false)
                ->assertDontSee('site.')
                ->assertDontSee('content.');
        }
    }

    public function test_a_missing_translation_falls_back_to_english(): void
    {
        $destination = Destination::factory()->create(['name' => ['en' => 'Shanidar Cave']]);

        $this->get('/kmr/destinations/'.$destination->slug)->assertSee('Shanidar Cave');
    }

    public function test_drafts_and_switched_off_governorates_stay_private(): void
    {
        $draft = Destination::factory()->draft()->create();
        $closed = Destination::factory()->for(Governorate::factory()->state(['is_active' => false]))->create();

        foreach ([$draft, $closed] as $destination) {
            $this->get('/en/destinations/'.$destination->slug)->assertNotFound();
            $this->get('/en/destinations/'.$destination->slug.'/directions')->assertNotFound();
            $this->get('/en/destinations')->assertDontSee($destination->name);
            $this->get('/en/map')->assertDontSee($destination->name);
            $this->getJson('/api/v1/destinations/'.$destination->slug)->assertNotFound();
        }

        $this->get('/en/governorates/'.$closed->governorate->slug)->assertNotFound();
    }

    public function test_places_can_be_filtered(): void
    {
        $lake = Category::factory()->create(['slug' => 'lake']);
        $match = Destination::factory()->hasAttached($lake)->create(['name' => ['en' => 'Blue Water', 'ar' => 'الماء الأزرق'], 'entry_fee' => 0, 'family_friendly' => true]);
        $paid = Destination::factory()->hasAttached($lake)->create(['name' => ['en' => 'Paid Water'], 'entry_fee' => 5000]);
        $peak = Destination::factory()->create(['name' => ['en' => 'Lonely Peak'], 'entry_fee' => 0]);

        $this->get('/en/destinations?type[]=lake&for[]=free&for[]=family')
            ->assertSee('Blue Water')->assertDontSee('Paid Water')->assertDontSee('Lonely Peak');

        $this->get('/en/destinations?q='.urlencode('الأزرق'))->assertSee('Blue Water')->assertDontSee('Lonely Peak');
        $this->get('/en/destinations?governorate='.$peak->governorate->slug)->assertSee('Lonely Peak')->assertDontSee('Paid Water');
    }

    public function test_malformed_filters_are_ignored(): void
    {
        $this->get('/en/destinations?q[]=a&governorate[]=b&type=c&for[][x]=d')->assertOk();
    }

    public function test_a_notice_shows_only_while_it_is_running(): void
    {
        $destination = Destination::factory()->create();
        Notice::factory()->for($destination)->create(['body' => ['en' => 'Parking is full']]);

        $this->get('/en/destinations/'.$destination->slug)->assertSee('Parking is full');

        $this->travel(4)->hours();

        $this->get('/en/destinations/'.$destination->slug)->assertDontSee('Parking is full');
    }

    public function test_nearby_places_come_closest_first(): void
    {
        $here = Destination::factory()->at(36.19, 44.01)->create();
        Destination::factory()->at(35.56, 45.44)->create(['name' => ['en' => 'Far Away']]);
        Destination::factory()->at(36.25, 44.05)->create(['name' => ['en' => 'Next Door']]);

        $this->get('/en/destinations/'.$here->slug)->assertSeeInOrder(['Next Door', 'Far Away']);
    }

    public function test_edited_site_texts_replace_the_shipped_wording(): void
    {
        SiteText::create(['key' => 'home.title', 'value' => ['en' => 'Come up to the mountains']]);

        $this->get('/en')->assertSee('Come up to the mountains');
        $this->get('/ar')->assertDontSee('Come up to the mountains');
    }

    public function test_search_engines_get_every_language(): void
    {
        $destination = Destination::factory()->create();

        $this->get('/ar/destinations/'.$destination->slug)
            ->assertSee('rel="canonical" href="'.url('/ar/destinations/'.$destination->slug).'"', false)
            ->assertSee('hreflang="ku-Latn" href="'.url('/kmr/destinations/'.$destination->slug).'"', false)
            ->assertSee('"@type":"TouristAttraction"', false);

        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/ckb/destinations/'.$destination->slug));
        $this->get('/robots.txt')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_unknown_addresses_get_the_site_own_404(): void
    {
        $this->get('/ar/nowhere')->assertNotFound()->assertSee('lang="ar"', false);
        $this->get('/nowhere')->assertNotFound()->assertSee('lang="en"', false);
    }
}
