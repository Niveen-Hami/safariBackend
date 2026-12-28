<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Support\PhotoStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PhotoStoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_photos_are_shrunk_and_get_a_thumbnail(): void
    {
        $path = $this->store(UploadedFile::fake()->image('huge.jpg', 2400, 1200));

        $this->assertSame([1920, 960], PhotoStore::dimensions($path));
        $this->assertSame([720, 360], PhotoStore::dimensions(PhotoStore::thumbPath($path)));
    }

    public function test_files_leave_with_the_place_they_belong_to(): void
    {
        $destination = Destination::factory()->create();
        $path = $this->store(UploadedFile::fake()->image('a.jpg', 400, 300));
        $destination->media()->create(['kind' => 'image', 'path' => $path]);

        $destination->delete();

        Storage::disk('public')->assertMissing([$path, PhotoStore::thumbPath($path)]);
        $this->assertDatabaseEmpty('media');
    }

    public function test_a_file_that_is_not_a_picture_is_refused(): void
    {
        $this->expectException(RuntimeException::class);

        $this->store(UploadedFile::fake()->createWithContent('fake.jpg', '<?php echo 1;'));
    }

    private function store(UploadedFile $file): string
    {
        return PhotoStore::put($file->getRealPath(), 'destinations');
    }
}
