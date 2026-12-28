<?php

namespace App\Filament\Forms;

use App\Support\MapLink;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\View;
use Filament\Support\Icons\Heroicon;

class LocationFields
{
    /**
     * Four ways to set a place: this phone's GPS, a pin on the map, typed numbers, or a pasted map link.
     *
     * @return list<Component>
     */
    public static function make(bool $required = false): array
    {
        return [
            TextInput::make('location_link')
                ->label(__('admin.fields.location_link'))
                ->helperText(__('admin.help.location_link'))
                ->dehydrated(false)
                ->suffixAction(Action::make('readLink')
                    ->label(__('admin.actions.read_link'))
                    ->icon(Heroicon::OutlinedMapPin)
                    ->action(self::readLink(...)))
                ->columnSpanFull(),
            View::make('filament.location-picker')->columnSpanFull(),
            TextInput::make('latitude')
                ->label(__('admin.fields.latitude'))
                ->numeric()->minValue(-90)->maxValue(90)
                ->required($required)
                ->requiredWith('longitude'),
            TextInput::make('longitude')
                ->label(__('admin.fields.longitude'))
                ->numeric()->minValue(-180)->maxValue(180)
                ->required($required)
                ->requiredWith('latitude'),
        ];
    }

    private static function readLink(?string $state, Set $set): void
    {
        $point = MapLink::coordinates((string) $state);

        if (! $point) {
            Notification::make()->title(__('admin.messages.link_unreadable'))->warning()->send();

            return;
        }

        $set('latitude', $point[0]);
        $set('longitude', $point[1]);
    }
}
