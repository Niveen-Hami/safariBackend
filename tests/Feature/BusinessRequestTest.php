<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Enums\RequestStatus;
use App\Models\Business;
use App\Models\BusinessRequest;
use App\Models\BusinessType;
use App\Models\Destination;
use App\Models\Governorate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_owner_can_ask_to_be_listed(): void
    {
        Storage::fake('public');

        $this->post('/ar/businesses/new', $this->details(['photos' => [UploadedFile::fake()->image('front.jpg', 900, 600)]]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('sent');

        $request = BusinessRequest::sole();
        $this->assertSame('ar', $request->locale);
        $this->assertSame(RequestStatus::New, $request->status);
        Storage::disk('public')->assertExists($request->media()->sole()->path);
        $this->assertSame(0, Business::count());
    }

    public function test_incomplete_requests_and_bots_are_stopped(): void
    {
        $this->post('/en/businesses/new', $this->details(['phone' => 'call me', 'description' => 'short', 'agree' => null]))
            ->assertSessionHasErrors(['phone', 'description', 'agree']);
        $this->post('/en/businesses/new', $this->details(['map_url' => 'javascript:alert(1)']))->assertSessionHasErrors('map_url');
        $this->post('/en/businesses/new', $this->details(['company' => 'Bot Ltd']))->assertSessionHas('sent');

        $this->assertSame(0, BusinessRequest::count());
    }

    public function test_accepting_makes_a_draft_with_the_photos(): void
    {
        Storage::fake('public');
        $falls = Destination::factory()->create();
        $request = BusinessRequest::factory()->create(['locale' => 'ar', 'destination_id' => $falls->id, 'business_name' => 'مطعم']);
        $request->media()->create(['kind' => 'image', 'path' => 'businesses/a.webp']);

        $business = $request->accept();

        $this->assertSame(PublishStatus::Draft, $business->status);
        $this->assertSame('مطعم', $business->getTranslation('name', 'ar'));
        $this->assertTrue($business->destinations->contains($falls));
        $this->assertCount(1, $business->media);
        $this->assertSame(RequestStatus::Accepted, $request->fresh()->status);
        $this->get('/en/businesses/'.$business->slug)->assertNotFound();
    }

    /** @return array<string, mixed> */
    private function details(array $changes = []): array
    {
        return [
            'business_name' => 'River Grill',
            'business_type_id' => BusinessType::factory()->create()->id,
            'governorate_id' => Governorate::factory()->create()->id,
            'description' => 'Grilled fish on a terrace beside the river.',
            'contact_name' => 'Demo Owner',
            'phone' => '0750 000 0000',
            'agree' => '1',
            ...$changes,
        ];
    }
}
