<?php

namespace Tests\Feature\Admin;

use App\Models\Business;
use App\Models\BusinessRequest;
use App\Models\Destination;
use App\Models\Experience;
use App\Models\Governorate;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_ordinary_and_suspended_accounts_are_refused(): void
    {
        $this->actingAs(User::factory()->create()->fresh())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create(['is_active' => false]))->get('/admin')->assertForbidden();
    }

    public function test_every_screen_opens_in_both_languages(): void
    {
        $destination = Destination::factory()->create();
        $experience = Experience::factory()->create();
        $governorate = Governorate::factory()->create();
        $business = Business::factory()->create();
        BusinessRequest::factory()->create();
        Review::factory()->for($business, 'subject')->create();
        Report::factory()->for($business, 'subject')->create();
        $this->actingAs(User::factory()->admin()->create());

        $screens = ['', '/destinations', '/destinations/create', "/destinations/$destination->id/edit", '/notices', '/experiences',
            '/experiences/create', "/experiences/$experience->id/edit", '/governorates', "/governorates/$governorate->id/edit",
            '/businesses', '/businesses/create', "/businesses/$business->id/edit", '/business-types', '/business-requests', '/reviews', '/contributions', '/reports',
            '/categories', '/amenities', '/contact-messages', '/site-texts', '/profile'];

        foreach (['en' => 'ltr', 'ar' => 'rtl'] as $locale => $direction) {
            $this->get('/admin/language/'.$locale)->assertRedirect();

            foreach ($screens as $screen) {
                $this->get('/admin'.$screen)->assertOk()->assertSee('dir="'.$direction.'"', false)->assertDontSee('admin.fields.')->assertDontSee('admin.models.');
            }
        }
    }

    public function test_only_offered_languages_can_be_chosen(): void
    {
        $this->get('/admin/language/kmr')->assertNotFound();
    }
}
