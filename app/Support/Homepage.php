<?php

namespace App\Support;

use App\Models\Destination;
use App\Models\Setting;
use Illuminate\Support\Collection;

class Homepage
{
    private const PICKS = 6;

    /**
     * Every section with its place on the page. Sections added to the config later join at the end.
     *
     * @return list<array{key: string, visible: bool}>
     */
    public static function sections(): array
    {
        $known = config('theme.sections');
        $sections = array_values(array_filter(Setting::read('sections', []), fn (array $section) => in_array($section['key'] ?? null, $known, true)));

        // A section added after the last save goes where it belongs by default: after the one before it.
        foreach ($known as $i => $key) {
            $keys = array_column($sections, 'key');

            if (! in_array($key, $keys, true)) {
                $before = array_search($known[$i - 1] ?? null, $keys, true);
                array_splice($sections, $before === false ? 0 : $before + 1, 0, [['key' => $key, 'visible' => true]]);
            }
        }

        return $sections;
    }

    /** @return list<string> */
    public static function visibleSections(): array
    {
        return array_column(array_filter(self::sections(), fn (array $section) => $section['visible']), 'key');
    }

    /**
     * The chosen places in the chosen order. Empty spots go to other places, those with a photo first.
     *
     * @param  Collection<int, Destination>  $places
     * @return Collection<int, Destination>
     */
    public static function picks(Collection $places): Collection
    {
        $chosen = collect(Setting::read('picks', []))->map(fn (int $id) => $places->firstWhere('id', $id))->filter();
        $others = $places->whereNotIn('id', $chosen->pluck('id'))->sortByDesc(fn (Destination $place) => $place->cover() !== null);

        return $chosen->concat($others)->take(self::PICKS)->values();
    }

    /** @return array{shade: int, clock: bool, button: string, link: ?string} */
    public static function hero(): array
    {
        return Setting::read('hero', []) + ['shade' => 65, 'clock' => true, 'button' => 'map', 'link' => 'destinations'];
    }
}
