<?php

namespace App\Filament\Resources\Businesses;

use App\Enums\PublishStatus;
use App\Filament\Resources\Destinations\DestinationsTable;
use App\Models\Business;
use App\Models\BusinessType;
use App\Models\Governorate;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BusinessResource extends Resource
{
    protected static ?string $model = Business::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.guide');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.business');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.businesses');
    }

    // The form is found by id so that renaming the slug does not break the edit page.
    protected static ?string $recordRouteKeyName = 'id';

    public static function getRecordTitle($record): ?string
    {
        return $record?->name;
    }

    public static function form(Schema $schema): Schema
    {
        return BusinessForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['governorate', 'type'])->withRating()->withSum('stats as views', 'views'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.fields.name'))
                    ->description(fn (Business $record) => $record->type->name.' · '.$record->governorate->name)
                    ->searchable(query: fn (Builder $query, string $search) => $query->named($search)),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge()->sortable(),
                TextColumn::make('rating')
                    ->label(__('admin.fields.rating'))
                    ->numeric(1)
                    ->description(fn (Business $record) => $record->reviews_count ? trans_choice('site.voices.count', $record->reviews_count) : null)
                    ->placeholder('–')
                    ->sortable(),
                TextColumn::make('views')->label(__('admin.stats.views'))->numeric()->placeholder('0')->sortable(),
                TextColumn::make('verified_at')->label(__('admin.fields.verified_at'))->since()->placeholder('–')->sortable(),
                DestinationsTable::translations(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(PublishStatus::class),
                SelectFilter::make('business_type_id')->label(__('admin.models.business_type'))
                    ->options(fn () => BusinessType::orderBy('sort')->get()->pluck('name', 'id')),
                SelectFilter::make('governorate_id')->label(__('admin.models.governorate'))
                    ->options(fn () => Governorate::orderBy('sort')->get()->pluck('name', 'id')),
                Filter::make('recheck')->label(__('admin.filters.recheck'))->query(fn (Builder $query) => $query->needsCheck()),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('checked')
                        ->label(__('admin.actions.mark_checked'))
                        ->icon(Heroicon::OutlinedCheckBadge)
                        ->action(fn (Business $record) => $record->update(['verified_at' => today()])),
                    Action::make('open')
                        ->label(__('admin.actions.view_on_site'))
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->visible(fn (Business $record) => $record->isVisible())
                        ->url(fn (Business $record) => route('businesses.show', ['locale' => app()->getLocale(), 'business' => $record]), true),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinesses::route('/'),
            'create' => Pages\CreateBusiness::route('/create'),
            'edit' => Pages\EditBusiness::route('/{record}/edit'),
        ];
    }
}
