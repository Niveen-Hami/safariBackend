<?php

namespace Tests\Feature\Admin;

use App\Filament\Pages\Appearance;
use App\Models\Destination;
use App\Models\Setting;
use App\Models\User;
use App\Support\PhotoStore;
use App\Support\Theme;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_colours_chosen_in_the_panel_reach_the_site(): void
    {
        Livewire::test(Appearance::class)
            ->fillForm(['colors.button' => '#0F6B76', 'colors.erbil' => '#ffee00'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/en')
            ->assertSee('--button:#0f6b76;', false)
            ->assertSee("[data-gov='erbil']{--gov:#ffee00;--on-gov:#050505;", false);
    }

    public function test_only_real_colours_are_accepted(): void
    {
        Livewire::test(Appearance::class)
            ->fillForm(['colors.button' => 'red;}body{display:none'])
            ->call('save')
            ->assertHasFormErrors(['colors.button']);

        Setting::write('colors', ['button' => '</style><script>']);

        $this->assertSame(Theme::defaults(), Theme::colors());
    }

    public function test_a_palette_fills_the_form_and_the_original_brings_everything_back(): void
    {
        Livewire::test(Appearance::class)
            ->fillForm(['colors.duhok' => '#123456'])
            ->callAction(TestAction::make('palette-lake')->schemaComponent())
            ->assertSet('data.colors.button', config('theme.palettes.lake.button'))
            ->assertSet('data.colors.duhok', '#123456')
            ->callAction(TestAction::make('palette-kilim')->schemaComponent())
            ->assertSet('data.colors', Theme::defaults());
    }

    public function test_colours_that_cannot_be_read_are_pointed_out(): void
    {
        foreach (config('theme.palettes') as $palette) {
            $this->assertSame([], Theme::hardToRead($palette + config('theme.governorates')));
        }

        $warning = __('admin.messages.hard_to_read', ['text' => __('admin.colors.ink'), 'background' => __('admin.colors.page')]);

        Livewire::test(Appearance::class)
            ->assertDontSee($warning)
            ->set('data.colors.ink', '#dddddd')
            ->assertSee($warning);
    }

    public function test_a_logo_is_stored_shown_and_cleaned_up(): void
    {
        $file = UploadedFile::fake()->image('logo.png', 600, 200);

        Livewire::test(Appearance::class)
            ->fillForm(['logo' => $file, 'logo_with_name' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $path = Setting::read('logo');
        Storage::disk('public')->assertExists($path);
        $this->get('/en')->assertSee('src="'.Theme::picture('logo').'" alt="Safari Kurdistan"', false);

        Livewire::test(Appearance::class)->fillForm(['logo' => null])->call('save');

        Storage::disk('public')->assertMissing([$path, PhotoStore::thumbPath($path)]);
        $this->assertNull(Theme::picture('logo'));
    }

    public function test_saving_again_keeps_the_pictures(): void
    {
        $file = UploadedFile::fake()->image('strip.png', 2400, 270);

        Livewire::test(Appearance::class)->fillForm(['strips.duhok' => $file, 'banner' => $file])->call('save');
        $path = Setting::read('strips')['duhok'];

        Livewire::test(Appearance::class)->call('save')->assertHasNoFormErrors();

        Storage::disk('public')->assertExists([$path, Setting::read('banner')]);
        $this->get('/en')->assertSee("--strip:url('".Storage::disk('public')->url($path)."')", false);
    }

    public function test_sections_are_hidden_and_reordered(): void
    {
        Destination::factory()->create();

        $this->get('/en')->assertSeeInOrder(['Where are you heading?', 'Places we keep going back to', 'app is on its way']);

        Setting::write('sections', [
            ['key' => 'app', 'visible' => true],
            ['key' => 'governorates', 'visible' => false],
            ['key' => 'gone', 'visible' => true],
        ]);

        $this->get('/en')
            ->assertSeeInOrder(['app is on its way', 'Places we keep going back to'])
            ->assertDontSee('Where are you heading?');
    }

    public function test_featured_places_follow_the_chosen_order(): void
    {
        $places = Destination::factory(3)->sequence(
            ['name' => ['en' => 'Alpha']], ['name' => ['en' => 'Bravo']], ['name' => ['en' => 'Charlie']],
        )->create(['season_months' => []]);

        Livewire::test(Appearance::class)
            ->fillForm(['picks' => [$places[2]->id, $places[0]->id]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/en')->assertViewHas('picks', fn ($picks) => $picks->pluck('name')->all() === ['Charlie', 'Alpha', 'Bravo']);
    }

    public function test_homepage_texts_and_links_can_be_changed(): void
    {
        Livewire::test(Appearance::class)
            ->fillForm([
                'texts.home_title.ar' => 'هيا نصعد',
                'texts.home_button.ar' => 'ابدأ الرحلة',
                'hero.button' => 'experiences',
                'hero.link' => null,
                'hero.clock' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/ar')
            ->assertSee('هيا نصعد')
            ->assertSee('<a class="button" href="'.route('experiences.index', ['locale' => 'ar']).'">ابدأ الرحلة</a>', false)
            ->assertDontSee('أو تصفّح القائمة')
            ->assertDontSee('data-clock', false);
    }
}
