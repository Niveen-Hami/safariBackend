<?php

namespace App\Filament\Forms;

use Closure;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;

class Translations
{
    /**
     * One tab per site language.
     *
     * @param  Closure(string $locale): array<Field>  $fields
     */
    public static function tabs(Closure $fields, bool $withStatus = false): Tabs
    {
        return Tabs::make('languages')
            ->contained(false)
            ->columnSpanFull()
            ->tabs(collect(config('locales.supported'))->map(fn (array $info, string $locale) => Tab::make($info['name'])
                ->schema([...$fields($locale), ...($withStatus ? [self::status($locale)] : [])]),
            )->values()->all());
    }

    public static function text(string $field, string $locale): TextInput
    {
        return TextInput::make("$field.$locale")
            ->label(__('admin.fields.'.$field))
            ->maxLength(190)
            ->extraInputAttributes(self::direction($locale));
    }

    public static function area(string $field, string $locale, int $rows = 3): Textarea
    {
        return Textarea::make("$field.$locale")
            ->label(__('admin.fields.'.$field))
            ->rows($rows)
            ->extraInputAttributes(self::direction($locale));
    }

    /** @return array{dir: string, lang: string} */
    public static function direction(string $locale): array
    {
        return ['dir' => config("locales.supported.$locale.dir"), 'lang' => $locale];
    }

    private static function status(string $locale): ToggleButtons
    {
        return ToggleButtons::make("translation_status.$locale")
            ->label(__('admin.translation.label'))
            ->options([
                'draft' => __('admin.translation.draft'),
                'reviewed' => __('admin.translation.reviewed'),
            ])
            ->colors(['draft' => 'warning', 'reviewed' => 'success'])
            ->default('draft')
            ->inline();
    }
}
