<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Forms\Translations;
use App\Models\Category;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.lists');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.category');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.categories');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Translations::tabs(fn (string $locale) => [
                Translations::text('name', $locale)->required($locale === 'en'),
            ]),
            TextInput::make('slug')
                ->label(__('admin.fields.slug'))
                ->alphaDash('ascii')->maxLength(60)
                ->unique(ignoreRecord: true)
                ->required(),
            Toggle::make('is_active')->label(__('admin.fields.is_active'))->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name')),
                TextColumn::make('destinations_count')->counts('destinations')->label(__('admin.models.destinations')),
                ToggleColumn::make('is_active')->label(__('admin.fields.is_active')),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCategories::route('/')];
    }
}
