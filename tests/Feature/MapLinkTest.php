<?php

namespace Tests\Feature;

use App\Support\MapLink;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MapLinkTest extends TestCase
{
    /** @return array<string, array{string, array{float, float}|null}> */
    public static function links(): array
    {
        return [
            'google place' => ['https://www.google.com/maps/place/Dukan/@35.9,44.9,12z/data=!3m1!4b1!4m6!3d35.9412!4d44.9631', [35.9412, 44.9631]],
            'google view' => ['https://www.google.com/maps/@36.1911,44.0092,15z', [36.1911, 44.0092]],
            'google search' => ['https://maps.google.com/?q=36.1911%2C44.0092', [36.1911, 44.0092]],
            'openstreetmap' => ['https://www.openstreetmap.org/#map=14/37.0920/43.4880', [37.092, 43.488]],
            'no position' => ['https://www.google.com/maps/search/waterfalls', null],
            'not on earth' => ['https://www.google.com/maps/@136.1911,44.0092,15z', null],
        ];
    }

    #[DataProvider('links')]
    public function test_it_reads_the_position(string $link, ?array $expected): void
    {
        $this->assertSame($expected, MapLink::coordinates($link));
    }

    public function test_short_links_are_followed_once(): void
    {
        Http::fake(['maps.app.goo.gl/*' => Http::response('', 302, ['Location' => 'https://www.google.com/maps/@36.6,44.5,15z'])]);

        $this->assertSame([36.6, 44.5], MapLink::coordinates('https://maps.app.goo.gl/abc'));
        Http::assertSentCount(1);
    }

    public function test_other_hosts_are_never_contacted(): void
    {
        Http::fake();

        $this->assertNull(MapLink::coordinates('http://169.254.169.254/latest'));
        Http::assertNothingSent();
    }
}
