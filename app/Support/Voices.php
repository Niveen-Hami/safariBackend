<?php

namespace App\Support;

use App\Enums\Moderation;
use App\Models\Business;
use App\Models\Contribution;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/** Reviews, photos and videos from visitors. */
class Voices
{
    private const PER_PAGE = 6;

    private const FILES = 24;

    /** @return array<string, mixed> what the "voices" component shows */
    public static function about(Destination|Business $subject, ?User $user): array
    {
        return [
            'reviews' => $subject->reviews()->approved()->with('user')->latest()->latest('id')
                ->simplePaginate(self::PER_PAGE, pageName: 'reviews')
                ->fragment('voices'),
            'files' => $subject->contributions()->approved()->with('user')->latest()->latest('id')->limit(self::FILES)->get(),
            'myReview' => $user ? $subject->reviews()->whereBelongsTo($user)->first() : null,
            'myFiles' => $user
                ? $subject->contributions()->whereBelongsTo($user)->where(fn (Builder $query) => $query->whereNot('status', Moderation::Approved))->latest()->get()
                : collect(),
        ];
    }

    /** Only what a visitor can see on the site: places by slug, reviews and files by id. */
    public static function subject(string $kind, string $key): Destination|Business|Review|Contribution
    {
        return match ($kind) {
            'destinations' => Destination::visible()->where('slug', $key)->firstOrFail(),
            'businesses' => Business::visible()->where('slug', $key)->firstOrFail(),
            'reviews' => Review::approved()->findOrFail($key),
            'files' => Contribution::approved()->findOrFail($key),
        };
    }

    public static function kind(Destination|Business|Review|Contribution $subject): string
    {
        return match (true) {
            $subject instanceof Destination => 'destinations',
            $subject instanceof Business => 'businesses',
            $subject instanceof Review => 'reviews',
            $subject instanceof Contribution => 'files',
        };
    }

    public static function url(Destination|Business|Review|Contribution $subject): string
    {
        $place = $subject instanceof Review || $subject instanceof Contribution ? $subject->subject : $subject;

        return route(self::kind($place).'.show', $place).'#voices';
    }
}
