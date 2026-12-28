<?php

namespace Tests\Feature\Admin;

use App\Enums\Moderation;
use App\Enums\PublishStatus;
use App\Enums\RequestStatus;
use App\Filament\Resources\Businesses\Pages\CreateBusiness;
use App\Filament\Resources\Businesses\Pages\EditBusiness;
use App\Filament\Resources\Businesses\Pages\ListBusinesses;
use App\Filament\Resources\BusinessRequests\Pages\ManageBusinessRequests;
use App\Filament\Resources\BusinessTypes\Pages\ManageBusinessTypes;
use App\Filament\Resources\Contributions\Pages\ManageContributions;
use App\Filament\Resources\Reports\Pages\ManageReports;
use App\Filament\Resources\Reviews\Pages\ManageReviews;
use App\Models\Business;
use App\Models\BusinessRequest;
use App\Models\BusinessType;
use App\Models\Contribution;
use App\Models\Destination;
use App\Models\Governorate;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VisitorsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_a_business_can_be_created_and_tied_to_a_place(): void
    {
        $place = Destination::factory()->create();

        Livewire::test(CreateBusiness::class)
            ->fillForm([
                'name.en' => 'River Grill',
                'slug' => 'river-grill',
                'business_type_id' => BusinessType::factory()->create()->id,
                'governorate_id' => Governorate::factory()->create()->id,
                'destinations' => [$place->id],
                'status' => PublishStatus::Published->value,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $business = Business::sole();
        $this->assertTrue($place->businesses->contains($business));
        $this->assertCount(0, $place->hiddenBusinesses);

        Livewire::test(EditBusiness::class, ['record' => $business->id])
            ->fillForm(['destinations' => [], 'hiddenDestinations' => [$place->id]])
            ->call('save')
            ->assertHasNoFormErrors();
        $this->assertCount(0, $place->businesses()->get());
        $this->assertCount(1, $place->hiddenBusinesses()->get());
    }

    public function test_businesses_not_checked_for_six_months_are_listed_apart(): void
    {
        $fresh = Business::factory()->create();
        $stale = Business::factory()->create(['verified_at' => today()->subMonths(7)]);

        Livewire::test(ListBusinesses::class)
            ->filterTable('recheck')
            ->assertCanSeeTableRecords([$stale])
            ->assertCanNotSeeTableRecords([$fresh])
            ->callAction(TestAction::make('checked')->table($stale));

        $this->assertTrue($stale->fresh()->verified_at->isToday());
    }

    public function test_types_can_be_added(): void
    {
        Livewire::test(ManageBusinessTypes::class)
            ->callAction('create', ['name' => ['en' => 'Spa'], 'slug' => 'spa', 'group' => 'play', 'is_active' => true])
            ->assertHasNoFormErrors();

        $this->assertSame('Spa', BusinessType::sole()->name);
    }

    public function test_a_request_moves_from_new_to_a_draft(): void
    {
        $request = BusinessRequest::factory()->create();

        Livewire::test(ManageBusinessRequests::class)
            ->callAction(TestAction::make('view')->table($request))
            ->assertHasNoErrors()
            ->unmountAction()
            ->callAction(TestAction::make('contacted')->table($request), ['notes' => 'Call back on Sunday']);
        $this->assertSame(RequestStatus::Contacted, $request->fresh()->status);

        Livewire::test(ManageBusinessRequests::class)->callAction(TestAction::make('accept')->table($request))->assertRedirect();
        $this->assertSame(PublishStatus::Draft, Business::sole()->status);
    }

    public function test_reviews_and_files_are_approved_or_refused_with_a_reason(): void
    {
        [$good, $bad] = Review::factory()->count(2)->create();
        $file = Contribution::factory()->create();

        Livewire::test(ManageReviews::class)
            ->assertCanSeeTableRecords([$good, $bad])
            ->callAction(TestAction::make('approve')->table($good))
            ->callAction(TestAction::make('reject')->table($bad), ['reason' => ''])
            ->assertHasFormErrors(['reason'])
            ->unmountAction()
            ->callAction(TestAction::make('reject')->table($bad), ['reason' => 'Rude'])
            ->filterTable('status', Moderation::Approved->value)
            ->callAction(TestAction::make('reply')->table($good), ['reply' => 'Thank you']);
        Livewire::test(ManageContributions::class)
            ->mountAction(TestAction::make('look')->table($file))->assertMountedActionModalSee($file->path)->unmountAction()
            ->callAction(TestAction::make('approve')->table($file));

        $this->assertSame([Moderation::Approved, 'Thank you'], [$good->fresh()->status, $good->fresh()->reply]);
        $this->assertSame([Moderation::Rejected, 'Rude'], [$bad->fresh()->status, $bad->fresh()->reject_reason]);
        $this->assertSame(Moderation::Approved, $file->fresh()->status);
    }

    public function test_a_reported_review_can_be_taken_down(): void
    {
        $review = Review::factory()->approved()->create();
        $report = Report::factory()->for($review, 'subject')->create();

        Livewire::test(ManageReports::class)
            ->assertCanSeeTableRecords([$report])
            ->callAction(TestAction::make('takeDown')->table($report));

        $this->assertSame(Moderation::Rejected, $review->fresh()->status);
        $this->assertNotNull($report->fresh()->handled_at);
    }
}
