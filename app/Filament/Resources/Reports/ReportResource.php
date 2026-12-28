<?php

namespace App\Filament\Resources\Reports;

use App\Models\Business;
use App\Models\Contribution;
use App\Models\Destination;
use App\Models\Report;
use App\Models\Review;
use App\Support\Voices;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static ?int $navigationSort = 4;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.visitors');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.report');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.reports');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Report::open()->count() ?: null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('subject'))
            ->columns([
                TextColumn::make('place')
                    ->label(__('admin.fields.about'))
                    ->state(fn (Report $record) => self::place($record)?->name)
                    ->description(fn (Report $record) => match (true) {
                        $record->subject instanceof Review => __('admin.models.review').': '.Str::limit((string) $record->subject->body, 60),
                        $record->subject instanceof Contribution => __('admin.models.contribution'),
                        default => null,
                    })
                    ->url(fn (Report $record) => ($place = self::place($record)) ? route(Voices::kind($place).'.show', ['locale' => app()->getLocale(), $place]) : null, true),
                TextColumn::make('reason')->label(__('admin.fields.reason')),
                TextColumn::make('note')->label(__('admin.fields.body'))->wrap()->placeholder('–')->extraAttributes(['dir' => 'auto']),
                TextColumn::make('created_at')->label(__('admin.fields.received_at'))->since()->sortable(),
            ])
            ->filters([
                Filter::make('open')->label(__('admin.filters.open_reports'))->query(fn (Builder $query) => $query->open())->default(),
            ])
            ->recordActions([
                Action::make('handled')
                    ->label(__('admin.actions.mark_handled'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->visible(fn (Report $record) => $record->handled_at === null)
                    ->action(fn (Report $record) => $record->update(['handled_at' => now()])),
                Action::make('takeDown')
                    ->label(__('admin.actions.take_down'))
                    ->icon(Heroicon::OutlinedEyeSlash)
                    ->color('danger')
                    ->visible(fn (Report $record) => $record->handled_at === null && ($record->subject instanceof Review || $record->subject instanceof Contribution))
                    ->requiresConfirmation()
                    ->action(function (Report $record) {
                        $record->subject->reject($record->reason->getLabel());
                        $record->update(['handled_at' => now()]);
                    }),
                DeleteAction::make()->iconButton(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageReports::route('/')];
    }

    private static function place(Report $report): Destination|Business|null
    {
        $subject = $report->subject;

        return $subject instanceof Review || $subject instanceof Contribution ? $subject->subject : $subject;
    }
}
