<?php

namespace App\Filament\Resources\Experiences;

use App\Enums\Difficulty;
use App\Enums\PublishStatus;
use App\Filament\Forms\MediaRepeater;
use App\Filament\Forms\Translations;
use App\Filament\Resources\Destinations\DestinationForm;
use App\Filament\Resources\Destinations\DestinationsTable;
use App\Models\Experience;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordRouteKeyName = 'id';

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.guide');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.experience');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.experiences');
    }

    public static function getRecordTitle($record): ?string
    {
        return $record?->title;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('experience')->persistTabInQueryString()->tabs([
                Tab::make(__('admin.tabs.texts'))->schema([
                    Translations::tabs(fn (string $locale) => [
                        Translations::text('title', $locale)
                            ->required($locale === 'en')
                            ->live(onBlur: true, condition: $locale === 'en')
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation) use ($locale) {
                                if ($locale === 'en' && $operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        Translations::area('summary', $locale, 2)->maxLength(300),
                        Translations::area('description', $locale, 8),
                        Translations::area('packing', $locale, 4)->helperText(__('admin.help.packing')),
                    ], withStatus: true),
                ]),
                Tab::make(__('admin.tabs.visit'))->columns(2)->schema([
                    Select::make('destinations')
                        ->label(__('admin.fields.stops'))
                        ->relationship('destinations', 'slug')
                        ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                        ->multiple()->preload()
                        ->columnSpanFull(),
                    TextInput::make('duration_hours')->label(__('admin.fields.duration_hours'))->integer()->minValue(1)->maxValue(500),
                    Select::make('difficulty')->label(__('admin.fields.difficulty'))->options(Difficulty::class),
                    DestinationForm::months(),
                ]),
                Tab::make(__('admin.tabs.media'))->schema([MediaRepeater::make('experiences')]),
                Tab::make(__('admin.tabs.publish'))->schema([
                    Select::make('status')
                        ->label(__('admin.fields.status'))
                        ->options(PublishStatus::class)
                        ->default(PublishStatus::Draft)
                        ->selectablePlaceholder(false)
                        ->required(),
                    TextInput::make('slug')
                        ->label(__('admin.fields.slug'))
                        ->alphaDash('ascii')->maxLength(120)
                        ->unique(ignoreRecord: true)
                        ->required(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')->label(__('admin.fields.title')),
                TextColumn::make('destinations_count')->counts('destinations')->label(__('admin.fields.stops')),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge(),
                DestinationsTable::translations(),
            ])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }
}
