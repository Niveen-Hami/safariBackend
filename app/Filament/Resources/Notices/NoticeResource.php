<?php

namespace App\Filament\Resources\Notices;

use App\Enums\NoticeState;
use App\Filament\Forms\Translations;
use App\Models\Destination;
use App\Models\Notice;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NoticeResource extends Resource
{
    protected static ?string $model = Notice::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.guide');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.notice');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.notices');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            Select::make('destination_id')
                ->label(__('admin.models.destination'))
                ->options(fn () => Destination::all()->pluck('name', 'id')->sort())
                ->searchable()
                ->required(),
            Select::make('state')->label(__('admin.fields.state'))->options(NoticeState::class)->required(),
            DateTimePicker::make('starts_at')
                ->label(__('admin.fields.starts_at'))
                ->default(now())->seconds(false)->required(),
            DateTimePicker::make('ends_at')
                ->label(__('admin.fields.ends_at'))
                ->helperText(__('admin.help.ends_at'))
                ->default(fn () => now()->endOfDay())->seconds(false)
                ->after('starts_at')->required(),
            Translations::tabs(fn (string $locale) => [Translations::text('body', $locale)]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('ends_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('destination'))
            ->columns([
                TextColumn::make('destination.name')->label(__('admin.models.destination'))->description(fn (Notice $record) => $record->body),
                TextColumn::make('state')->label(__('admin.fields.state'))->badge(),
                TextColumn::make('starts_at')->label(__('admin.fields.starts_at'))->dateTime('d/m H:i')->sortable(),
                TextColumn::make('ends_at')->label(__('admin.fields.ends_at'))->dateTime('d/m H:i')->sortable(),
            ])
            ->filters([
                Filter::make('running')
                    ->label(__('admin.filters.running'))
                    ->query(fn (Builder $query) => $query->where('ends_at', '>', now()))
                    ->default(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageNotices::route('/')];
    }
}
