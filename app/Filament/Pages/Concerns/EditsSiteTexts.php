<?php

namespace App\Filament\Pages\Concerns;

use App\Filament\Forms\Translations;
use App\Models\SiteText;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Tabs;
use Illuminate\Support\Facades\Lang;

trait EditsSiteTexts
{
    /** @param  list<string>  $keys */
    private static function textFields(array $keys): Tabs
    {
        return Translations::tabs(fn (string $locale) => array_map(
            fn (string $key) => Textarea::make('texts.'.self::field($key).'.'.$locale)
                ->label(__('admin.site_texts.'.self::field($key)))
                ->placeholder(Lang::get('content', locale: $locale)[$key] ?? Lang::get('content', locale: 'en')[$key])
                ->autosize()
                ->rows(1)
                ->extraInputAttributes(Translations::direction($locale)),
            $keys,
        ));
    }

    /**
     * @param  list<string>  $keys
     * @return array<string, array<string, string>>
     */
    private static function savedTexts(array $keys): array
    {
        return SiteText::whereIn('key', $keys)->get()
            ->mapWithKeys(fn (SiteText $text) => [self::field($text->key) => $text->getTranslations('value')])
            ->all();
    }

    /**
     * @param  list<string>  $keys
     * @param  array<string, array<string, ?string>>  $texts
     */
    private static function storeTexts(array $keys, array $texts): void
    {
        foreach ($keys as $key) {
            $values = array_filter($texts[self::field($key)] ?? [], filled(...));
            $text = SiteText::firstOrNew(['key' => $key]);

            if ($values !== []) {
                $text->replaceTranslations('value', $values)->save();
            } elseif ($text->exists) {
                $text->delete();
            }
        }
    }

    /** Livewire reads a dot as nesting. */
    private static function field(string $key): string
    {
        return str_replace('.', '_', $key);
    }
}
