<?php

namespace App\Filament\Resources\Destinations;

use App\Enums\NoticeState;
use App\Enums\PublishStatus;
use App\Models\Destination;
use App\Models\Governorate;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DestinationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label(__('admin.fields.name'))
                    ->description(fn (Destination $record) => $record->governorate->name)
                    ->searchable(query: fn (Builder $query, string $search) => $query->named($search)),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge()->sortable(),
                TextColumn::make('completeness')
                    ->label(__('admin.fields.completeness'))
                    ->state(fn (Destination $record) => $record->completeness())
                    ->suffix('%')
                    ->badge()
                    ->color(fn (int $state) => match (true) {
                        $state === 100 => 'success',
                        $state >= 60 => 'warning',
                        default => 'danger',
                    })
                    ->tooltip(fn (Destination $record) => collect($record->gaps())->map(fn (string $gap) => __('admin.gaps.'.$gap))->join(' · ') ?: null),
                self::translations(),
                TextColumn::make('currentNotice.state')->label(__('admin.models.notice'))->badge()->placeholder('–'),
                TextColumn::make('updated_at')->label(__('admin.fields.updated_at'))->since()->sortable()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(PublishStatus::class),
                SelectFilter::make('governorate_id')
                    ->label(__('admin.models.governorate'))
                    ->options(fn () => Governorate::orderBy('sort')->get()->pluck('name', 'id')),
            ])
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    self::notice(),
                    Action::make('open')
                        ->label(__('admin.actions.view_on_site'))
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->visible(fn (Destination $record) => $record->isVisible())
                        ->url(fn (Destination $record) => route('destinations.show', ['locale' => app()->getLocale(), 'destination' => $record]), true),
                    DeleteAction::make(),
                ]),
            ]);
    }

    /** One badge per language: green when reviewed, amber when drafted, red when missing. */
    public static function translations(): TextColumn
    {
        return TextColumn::make('languages')
            ->label(__('admin.fields.languages'))
            ->state(array_keys(config('locales.supported')))
            ->badge()
            ->formatStateUsing(fn (string $state) => config("locales.supported.$state.short"))
            ->color(fn (string $state, $record) => match ($record->translationState($state)) {
                'reviewed' => 'success',
                'draft' => 'warning',
                default => 'danger',
            })
            ->tooltip(__('admin.help.languages'));
    }

    private static function notice(): Action
    {
        return Action::make('notice')
            ->label(__('admin.actions.set_notice'))
            ->icon(Heroicon::OutlinedMegaphone)
            ->schema([
                Select::make('state')->label(__('admin.fields.state'))->options(NoticeState::class)->required(),
                DateTimePicker::make('ends_at')
                    ->label(__('admin.fields.ends_at'))
                    ->helperText(__('admin.help.ends_at'))
                    ->default(fn () => now()->endOfDay())
                    ->seconds(false)
                    ->after('now')
                    ->required(),
                ...array_map(
                    fn (string $locale) => TextInput::make("body.$locale")
                        ->label(__('admin.fields.body').' ('.config("locales.supported.$locale.name").')')
                        ->maxLength(190),
                    array_keys(config('locales.supported')),
                ),
            ])
            ->action(fn (Destination $record, array $data) => $record->notices()->create($data + ['starts_at' => now()]))
            ->successNotificationTitle(__('admin.messages.notice_saved'));
    }
}
