<?php

namespace App\Filament\Resources\Governorates;

use App\Filament\Forms\LocationFields;
use App\Filament\Forms\MediaRepeater;
use App\Filament\Forms\Translations;
use App\Filament\Resources\Destinations\DestinationsTable;
use App\Models\Governorate;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** The four governorates are part of the design (map, weaving, colours), so they are edited but not added here. */
class GovernorateResource extends Resource
{
    protected static ?string $model = Governorate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordRouteKeyName = 'id';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.guide');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.governorate');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.governorates');
    }

    public static function getRecordTitle($record): ?string
    {
        return $record?->name;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Section::make(__('admin.tabs.texts'))->schema([
                Translations::tabs(fn (string $locale) => [
                    Translations::text('name', $locale)->required($locale === 'en'),
                    Translations::area('summary', $locale, 2)->maxLength(300),
                ], withStatus: true),
                Toggle::make('is_active')->label(__('admin.fields.is_active'))->helperText(__('admin.help.governorate_active')),
            ]),
            Section::make(__('admin.sections.map_view'))->collapsed()->columns(2)->schema([
                ...LocationFields::make(required: true),
                TextInput::make('zoom')->label(__('admin.fields.zoom'))->integer()->minValue(6)->maxValue(14)->required(),
            ]),
            Section::make(__('admin.tabs.media'))->schema([MediaRepeater::make('governorates')]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name')),
                TextColumn::make('destinations_count')->counts('destinations')->label(__('admin.models.destinations')),
                DestinationsTable::translations(),
                IconColumn::make('is_active')->label(__('admin.fields.is_active'))->boolean(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGovernorates::route('/'),
            'edit' => Pages\EditGovernorate::route('/{record}/edit'),
        ];
    }
}
