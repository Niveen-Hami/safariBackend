<?php

namespace Tests\Feature\Admin;

use App\Enums\MessageStatus;
use App\Enums\NoticeState;
use App\Enums\PublishStatus;
use App\Filament\Pages\EditSiteTexts;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Filament\Resources\Destinations\Pages\CreateDestination;
use App\Filament\Resources\Destinations\Pages\EditDestination;
use App\Filament\Resources\Destinations\Pages\ListDestinations;
use App\Filament\Widgets\PopularPlaces;
use App\Filament\Widgets\UnfinishedPlaces;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\DestinationStat;
use App\Models\Governorate;
use App\Models\SiteText;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EditingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_a_place_is_created_with_its_translations(): void
    {
        $governorate = Governorate::factory()->create();
        $category = Category::factory()->create();

        Livewire::test(CreateDestination::class)
            ->fillForm([
                'name' => ['en' => 'Shanidar Cave', 'ar' => 'كهف شانيدر'],
                'summary' => ['en' => 'A cave above the Zab.'],
                'governorate_id' => $governorate->id,
                'categories' => [$category->id],
                'latitude' => 36.8,
                'longitude' => 44.22,
                'season_months' => [10, 4],
                'entry_fee' => 0,
                'status' => PublishStatus::Published,
                'slug' => 'shanidar-cave',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $destination = Destination::firstWhere('slug', 'shanidar-cave');
        $this->assertSame(['en' => 'Shanidar Cave', 'ar' => 'كهف شانيدر'], $destination->getTranslations('name'));
        $this->assertSame([4, 10], $destination->season_months);
        $this->assertTrue($destination->isFree());
        $this->assertTrue($destination->categories->contains($category));
        $this->get('/ar/destinations/shanidar-cave')->assertOk()->assertSee('كهف شانيدر');
    }

    public function test_saving_an_untouched_place_changes_nothing(): void
    {
        $destination = Destination::factory()->create(['family_friendly' => null, 'child_friendly' => false, 'season_months' => [5]]);
        $before = $destination->fresh()->only(['name', 'summary', 'latitude', 'family_friendly', 'child_friendly', 'season_months', 'slug', 'status']);

        Livewire::test(EditDestination::class, ['record' => $destination->id])->call('save')->assertHasNoFormErrors();

        $this->assertEquals($before, $destination->fresh()->only(array_keys($before)));
    }

    public function test_an_uploaded_photo_becomes_the_cover(): void
    {
        $destination = Destination::factory()->create();

        Livewire::test(EditDestination::class, ['record' => $destination->id])
            ->fillForm(['media' => ['one' => ['kind' => 'image', 'path' => [UploadedFile::fake()->image('cave.jpg', 900, 600)]]]])
            ->call('save')
            ->assertHasNoFormErrors();

        $cover = $destination->fresh()->cover();
        $this->assertStringEndsWith('.webp', $cover->path);
        $this->assertSame(900, $cover->width);
        Storage::disk('public')->assertExists($cover->path);
    }

    public function test_an_address_must_be_unique_and_english_name_present(): void
    {
        Destination::factory()->create(['slug' => 'taken']);

        Livewire::test(CreateDestination::class)
            ->fillForm(['name' => ['en' => ''], 'slug' => 'taken'])
            ->call('create')
            ->assertHasFormErrors(['name.en' => 'required', 'slug' => 'unique', 'governorate_id' => 'required']);
    }

    public function test_a_pasted_map_link_fills_the_coordinates(): void
    {
        Livewire::test(CreateDestination::class)
            ->fillForm(['location_link' => 'https://www.google.com/maps/@36.1911,44.0092,15z'])
            ->callAction(TestAction::make('readLink')->schemaComponent('location_link'))
            ->assertSchemaStateSet(['latitude' => 36.1911, 'longitude' => 44.0092]);
    }

    public function test_a_notice_is_posted_from_the_list(): void
    {
        $destination = Destination::factory()->create();

        Livewire::test(ListDestinations::class)
            ->assertCanSeeTableRecords([$destination])
            ->callAction(TestAction::make('notice')->table($destination), ['state' => NoticeState::Full, 'ends_at' => now()->addHours(5)])
            ->assertHasNoActionErrors();

        $this->assertSame(NoticeState::Full, $destination->fresh()->currentNotice->state);
    }

    public function test_the_list_is_searched_in_any_language(): void
    {
        $cave = Destination::factory()->create(['name' => ['en' => 'Shanidar Cave', 'ckb' => 'ئەشکەوتی شانەدەر']]);
        $other = Destination::factory()->create();

        Livewire::test(ListDestinations::class)->searchTable('شانەدەر')->assertCanSeeTableRecords([$cave])->assertCanNotSeeTableRecords([$other]);
    }

    public function test_a_category_is_added(): void
    {
        Livewire::test(ManageCategories::class)
            ->callAction('create', ['name' => ['en' => 'Cave', 'ar' => 'كهف'], 'slug' => 'cave', 'is_active' => true])
            ->assertHasNoActionErrors();

        $this->assertSame('كهف', Category::firstWhere('slug', 'cave')->getTranslation('name', 'ar'));
    }

    public function test_site_texts_are_saved_and_cleared(): void
    {
        Livewire::test(EditSiteTexts::class)
            ->fillForm(['texts' => ['about_title' => ['en' => 'Up we go', 'ar' => 'هيا نصعد']]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/ar/about')->assertSee('هيا نصعد');
        $this->assertDatabaseCount('site_texts', 1);

        Livewire::test(EditSiteTexts::class)
            ->assertSet('data.texts.about_title.en', 'Up we go')
            ->fillForm(['texts' => ['about_title' => ['en' => null, 'ar' => null]]])
            ->call('save');

        $this->assertNull(SiteText::first());
    }

    public function test_reading_a_message_marks_it_as_read(): void
    {
        $message = ContactMessage::create(['name' => 'Azad', 'email' => 'azad@example.com', 'message' => 'Is the road open?', 'locale' => 'en']);

        Livewire::test(ManageContactMessages::class)
            ->callAction(TestAction::make('replied')->table($message));

        $this->assertSame(MessageStatus::Replied, $message->fresh()->status);
    }

    public function test_the_dashboard_points_at_popular_and_unfinished_places(): void
    {
        [$quiet, $popular] = Destination::factory(2)->create();
        DestinationStat::record($popular, 'views');

        Livewire::test(PopularPlaces::class)->assertCanSeeTableRecords([$popular])->assertCanNotSeeTableRecords([$quiet]);
        Livewire::test(UnfinishedPlaces::class)->assertCanSeeTableRecords([$quiet, $popular]);
    }
}
