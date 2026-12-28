<?php

namespace App\Filament\Resources\BusinessTypes;

use App\Enums\BusinessGroup;
use App\Filament\Forms\Translations;
use App\Models\BusinessRequest;
use App\Models\BusinessType;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class BusinessTypeResource extends Resource
{
    protected static ?string $model = BusinessType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.lists');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.business_type');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.business_types');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Translations::tabs(fn (string $locale) => [
                Translations::text('name', $locale)->required($locale === 'en'),
            ]),
            Select::make('group')->label(__('admin.fields.group'))->options(BusinessGroup::class)->required(),
            TextInput::make('slug')
                ->label(__('admin.fields.slug'))
                ->alphaDash('ascii')->maxLength(60)
                ->unique(ignoreRecord: true)
                ->required(),
            Toggle::make('is_active')->label(__('admin.fields.in_lists'))->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name')),
                TextColumn::make('group')->label(__('admin.fields.group')),
                TextColumn::make('businesses_count')->counts('businesses')->label(__('admin.models.businesses')),
                ToggleColumn::make('is_active')->label(__('admin.fields.in_lists')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (BusinessType $record) => $record->businesses()->exists() || BusinessRequest::whereBelongsTo($record, 'type')->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBusinessTypes::route('/')];
    }
}
