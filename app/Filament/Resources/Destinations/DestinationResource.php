<?php

namespace App\Filament\Resources\Destinations;

use App\Models\Destination;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DestinationResource extends Resource
{
    protected static ?string $model = Destination::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static ?int $navigationSort = 1;

    // The form is found by id so that renaming the slug does not break the edit page.
    protected static ?string $recordRouteKeyName = 'id';

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.guide');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.destination');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.destinations');
    }

    public static function getRecordTitle($record): ?string
    {
        return $record?->name;
    }

    public static function form(Schema $schema): Schema
    {
        return DestinationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DestinationsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['governorate', 'categories', 'media', 'currentNotice']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDestinations::route('/'),
            'create' => Pages\CreateDestination::route('/create'),
            'edit' => Pages\EditDestination::route('/{record}/edit'),
        ];
    }
}
