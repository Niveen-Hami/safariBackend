<?php

namespace App\Filament\Resources\Destinations;

use App\Enums\PublishStatus;
use App\Enums\RoadType;
use App\Filament\Forms\LocationFields;
use App\Filament\Forms\MediaRepeater;
use App\Filament\Forms\Translations;
use App\Filament\Resources\Businesses\BusinessForm;
use App\Models\Governorate;
use App\Support\Nearby;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DestinationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('destination')->persistTabInQueryString()->tabs([
                Tab::make(__('admin.tabs.texts'))->schema([self::texts()]),
                Tab::make(__('admin.tabs.visit'))->schema(self::visit()),
                Tab::make(__('admin.tabs.location'))->columns(2)->schema([
                    Select::make('governorate_id')
                        ->label(__('admin.models.governorate'))
                        ->options(fn () => Governorate::orderBy('sort')->get()->pluck('name', 'id'))
                        ->required()
                        ->columnSpanFull(),
                    ...LocationFields::make(),
                    TextInput::make('map_url')
                        ->label(__('admin.fields.map_url'))
                        ->helperText(__('admin.help.map_url'))
                        ->url()->maxLength(500)
                        ->columnSpanFull(),
                ]),
                Tab::make(__('admin.models.businesses'))->schema([
                    BusinessForm::places('businesses', __('admin.fields.shown_here'), __('admin.help.shown_here', ['km' => Nearby::KILOMETRES])),
                    BusinessForm::places('hiddenBusinesses', __('admin.fields.hidden_here'), __('admin.help.hidden_at')),
                ]),
                Tab::make(__('admin.tabs.media'))->schema([MediaRepeater::make('destinations')]),
                Tab::make(__('admin.tabs.publish'))->schema([
                    Select::make('status')
                        ->label(__('admin.fields.status'))
                        ->options(PublishStatus::class)
                        ->default(PublishStatus::Draft)
                        ->selectablePlaceholder(false)
                        ->required(),
                    TextInput::make('slug')
                        ->label(__('admin.fields.slug'))
                        ->helperText(__('admin.help.slug'))
                        ->alphaDash('ascii')->maxLength(120)
                        ->unique(ignoreRecord: true)
                        ->required(),
                ]),
            ]),
        ]);
    }

    private static function texts(): Tabs
    {
        return Translations::tabs(fn (string $locale) => [
            Translations::text('name', $locale)
                ->required($locale === 'en')
                ->live(onBlur: true, condition: $locale === 'en')
                ->afterStateUpdated(function (?string $state, Set $set, string $operation) use ($locale) {
                    if ($locale === 'en' && $operation === 'create') {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            Translations::area('summary', $locale, 2)->maxLength(300)->helperText(__('admin.help.summary')),
            Translations::area('description', $locale, 8),
            Translations::area('visitor_notes', $locale),
            Translations::text('address', $locale),
            Translations::text('best_time', $locale),
            Translations::text('opening_hours', $locale),
        ], withStatus: true);
    }

    /** @return list<Section> */
    private static function visit(): array
    {
        $yesNoUnknown = fn (string $field) => Select::make($field)
            ->label(__('admin.fields.'.$field))
            ->placeholder(__('admin.unknown'))
            ->boolean();

        return [
            Section::make(__('admin.sections.kind'))->columns(2)->schema([
                Select::make('categories')
                    ->label(__('admin.models.categories'))
                    ->relationship('categories', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->multiple()->preload(),
                Select::make('amenities')
                    ->label(__('admin.models.amenities'))
                    ->relationship('amenities', 'slug')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                    ->multiple()->preload(),
            ]),
            Section::make(__('admin.sections.practical'))->columns(3)->schema([
                TextInput::make('entry_fee')
                    ->label(__('admin.fields.entry_fee'))
                    ->helperText(__('admin.help.entry_fee'))
                    ->integer()->minValue(0),
                Select::make('currency')
                    ->label(__('admin.fields.currency'))
                    ->options(['IQD' => 'IQD', 'USD' => 'USD'])
                    ->default('IQD')->selectablePlaceholder(false)->required(),
                TextInput::make('visit_minutes')->label(__('admin.fields.visit_minutes'))->integer()->minValue(5)->maxValue(10000),
                Select::make('road_type')->label(__('admin.fields.road_type'))->options(RoadType::class),
                TextInput::make('elevation')->label(__('admin.fields.elevation'))->integer()->minValue(0)->maxValue(4000)->suffix('m'),
                $yesNoUnknown('car_accessible'),
                $yesNoUnknown('family_friendly'),
                $yesNoUnknown('child_friendly'),
                self::months(),
            ]),
            Section::make(__('admin.sections.contact'))->columns(2)->schema([
                TextInput::make('phone')->label(__('admin.fields.phone'))->tel()->maxLength(40),
                TextInput::make('website')->label(__('admin.fields.website'))->url()->maxLength(190),
                TextInput::make('instagram')->label('Instagram')->url()->maxLength(190),
                TextInput::make('facebook')->label('Facebook')->url()->maxLength(190),
            ]),
        ];
    }

    public static function months(): CheckboxList
    {
        $months = __('site.months');

        return CheckboxList::make('season_months')
            ->label(__('admin.fields.season_months'))
            ->options(array_combine(range(1, 12), $months))
            ->dehydrateStateUsing(fn (?array $state) => collect($state)->map(intval(...))->sort()->values()->all() ?: null)
            ->columns(['default' => 3, 'md' => 6])
            ->columnSpanFull();
    }
}
