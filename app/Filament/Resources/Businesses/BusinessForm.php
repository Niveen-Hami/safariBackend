<?php

namespace App\Filament\Resources\Businesses;

use App\Enums\PriceLevel;
use App\Enums\PublishStatus;
use App\Filament\Forms\LocationFields;
use App\Filament\Forms\MediaRepeater;
use App\Filament\Forms\Translations;
use App\Models\BusinessType;
use App\Models\Governorate;
use App\Support\Nearby;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BusinessForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            Tabs::make('business')->persistTabInQueryString()->tabs([
                Tab::make(__('admin.tabs.texts'))->schema([self::texts()]),
                Tab::make(__('admin.tabs.details'))->schema(self::details()),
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
                    self::places('destinations', __('admin.fields.shown_at'), __('admin.help.shown_at', ['km' => Nearby::KILOMETRES])),
                    self::places('hiddenDestinations', __('admin.fields.hidden_at'), __('admin.help.hidden_at')),
                ]),
                Tab::make(__('admin.tabs.media'))->schema([MediaRepeater::make('businesses')]),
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
                        ->notIn(['new'])
                        ->required(),
                ]),
            ]),
        ]);
    }

    /** Businesses or destinations tied together by hand, whatever the distance. */
    public static function places(string $relationship, string $label, string $help): Select
    {
        return Select::make($relationship)
            ->label($label)
            ->helperText($help)
            ->relationship($relationship, 'slug')
            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
            ->multiple()->preload()
            ->columnSpanFull();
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
            Translations::area('description', $locale, 6),
            Translations::text('address', $locale),
            Translations::text('opening_hours', $locale),
        ], withStatus: true);
    }

    /** @return list<Section> */
    private static function details(): array
    {
        return [
            Section::make(__('admin.sections.practical'))->columns(2)->schema([
                Select::make('business_type_id')
                    ->label(__('admin.models.business_type'))
                    ->options(fn () => BusinessType::orderBy('sort')->get()
                        ->groupBy(fn (BusinessType $type) => $type->group->getLabel())
                        ->map(fn ($types) => $types->pluck('name', 'id')))
                    ->required(),
                Select::make('price_level')->label(__('admin.fields.price_level'))->options(PriceLevel::class)->placeholder(__('admin.unknown')),
                Select::make('family_friendly')->label(__('admin.fields.family_friendly'))->placeholder(__('admin.unknown'))->boolean(),
                DatePicker::make('verified_at')->label(__('admin.fields.verified_at'))->helperText(__('admin.help.verified_at'))->maxDate(today())->default(today()),
                Toggle::make('is_recommended')->label(__('admin.fields.is_recommended'))->helperText(__('admin.help.is_recommended')),
            ]),
            Section::make(__('admin.sections.contact'))->columns(2)->schema([
                TextInput::make('phone')->label(__('admin.fields.phone'))->tel()->maxLength(40),
                TextInput::make('whatsapp')->label('WhatsApp')->tel()->maxLength(40),
                TextInput::make('website')->label(__('admin.fields.website'))->url()->maxLength(190),
                TextInput::make('instagram')->label('Instagram')->url()->maxLength(190),
                TextInput::make('facebook')->label('Facebook')->url()->maxLength(190),
            ]),
        ];
    }
}
