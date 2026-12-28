<?php

namespace Tests\Feature;

use App\Enums\Moderation;
use App\Models\Business;
use App\Models\Contribution;
use App\Models\Destination;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VoicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_read_but_not_write(): void
    {
        $place = Destination::factory()->create();

        $this->get('/en/destinations/'.$place->slug)->assertOk()->assertDontSee('name="rating"', false);
        $this->post("/en/destinations/$place->slug/reviews", ['rating' => 5])->assertRedirect();
        $this->post("/en/destinations/$place->slug/files")->assertRedirect();

        $this->assertSame(0, Review::count() + Contribution::count());
    }

    public function test_a_review_waits_for_approval_and_can_be_rewritten(): void
    {
        $user = User::factory()->create();

        foreach (['destinations' => Destination::factory()->create(), 'businesses' => Business::factory()->create()] as $kind => $place) {
            $page = "/en/$kind/$place->slug";
            $this->actingAs($user)->get($page)->assertOk()->assertSee('name="rating"', false);
            $this->post("$page/reviews", ['rating' => 4, 'body' => 'Lovely at sunset'])->assertSessionHasNoErrors();
            $review = $place->reviews()->sole();

            $this->app['auth']->forgetGuards();
            $this->flushSession();
            $this->get($page)->assertDontSee('Lovely at sunset');

            $review->approve();
            $this->get($page)->assertSee('Lovely at sunset');

            $this->actingAs($user)->post("$page/reviews", ['rating' => 2, 'body' => 'Crowded now']);
            $this->assertSame(Moderation::Pending, $place->reviews()->sole()->status);
        }
    }

    public function test_a_review_needs_a_rating_from_one_to_five(): void
    {
        $place = Destination::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->post("/en/destinations/$place->slug/reviews", ['rating' => 6])->assertSessionHasErrors('rating');
        $this->post("/en/destinations/$place->slug/reviews", ['body' => 'No rating'])->assertSessionHasErrors('rating');
    }

    public function test_the_author_sees_why_something_was_refused(): void
    {
        $review = Review::factory()->create();
        $review->reject('Please leave out names');
        $page = '/en/destinations/'.$review->subject->slug;

        $this->get($page)->assertDontSee('Please leave out names');
        $this->actingAs($review->user)->get($page)->assertSee('Please leave out names');
    }

    public function test_photos_and_videos_are_shown_once_approved(): void
    {
        Storage::fake('public');
        $place = Destination::factory()->create();

        $this->actingAs(User::factory()->create())->post("/en/destinations/$place->slug/files", [
            'files' => [UploadedFile::fake()->image('a.jpg', 800, 600), UploadedFile::fake()->create('b.mp4', 900, 'video/mp4')],
            'caption' => 'From the bridge',
            'agree' => '1',
        ])->assertSessionHasNoErrors();

        [$photo, $video] = Contribution::orderBy('id')->get();
        $this->assertSame(['image', 'video'], [$photo->kind, $video->kind]);
        Storage::disk('public')->assertExists([$photo->path, $video->path]);

        $this->app['auth']->forgetGuards();
        $this->flushSession();
        $this->get('/en/destinations/'.$place->slug)->assertDontSee($photo->path);
        $photo->approve();
        $video->approve();
        $this->get('/en/destinations/'.$place->slug)->assertSee($photo->path)->assertSee($video->path);

        $photo->delete();
        Storage::disk('public')->assertMissing($photo->path);
    }

    public function test_other_files_and_long_uploads_are_refused(): void
    {
        Storage::fake('public');
        $place = Destination::factory()->create();
        $this->actingAs(User::factory()->create());
        $send = fn (UploadedFile $file, string $agree = '1') => $this->post("/en/destinations/$place->slug/files", ['files' => [$file], 'agree' => $agree]);

        $send(UploadedFile::fake()->create('page.html', 10, 'text/html'))->assertSessionHasErrors('files.0');
        $send(UploadedFile::fake()->create('broken.jpg', 10, 'image/jpeg'))->assertSessionHasErrors('files.0');
        $send(UploadedFile::fake()->create('long.mp4', 101 * 1024, 'video/mp4'))->assertSessionHasErrors('files.0');
        $send(UploadedFile::fake()->image('a.jpg'), '')->assertSessionHasErrors('agree');

        $this->assertSame(0, Contribution::count());
    }

    public function test_people_can_only_delete_what_is_theirs(): void
    {
        Storage::fake('public');
        $review = Review::factory()->create();
        $file = Contribution::factory()->create();

        $this->actingAs(User::factory()->create());
        $this->delete(route('reviews.destroy', ['locale' => 'en', 'review' => $review]))->assertForbidden();
        $this->delete(route('contributions.destroy', ['locale' => 'en', 'contribution' => $file]))->assertForbidden();

        $this->actingAs($review->user)->delete(route('reviews.destroy', ['locale' => 'en', 'review' => $review]))->assertRedirect();
        $this->assertModelMissing($review);
    }

    public function test_anyone_can_report_what_is_visible(): void
    {
        $review = Review::factory()->approved()->create();
        $hidden = Review::factory()->create();
        $place = $review->subject;

        $this->post("/en/destinations/$place->slug/report", ['reason' => 'closed'])->assertSessionHas('voices');
        $this->post("/en/reviews/$review->id/report", ['reason' => 'offensive', 'note' => 'Rude'])->assertSessionHas('voices');
        $this->post("/en/reviews/$review->id/report", ['reason' => 'other', 'website' => 'spam'])->assertSessionHas('voices');
        $this->post("/en/reviews/$hidden->id/report", ['reason' => 'other'])->assertNotFound();

        $this->assertSame(2, Report::count());
    }
}
