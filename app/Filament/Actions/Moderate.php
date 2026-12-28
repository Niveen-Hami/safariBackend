<?php

namespace App\Filament\Actions;

use App\Enums\Moderation;
use App\Models\Contribution;
use App\Models\Review;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

class Moderate
{
    public static function approve(): Action
    {
        return Action::make('approve')
            ->label(__('admin.actions.approve'))
            ->icon(Heroicon::OutlinedCheck)
            ->color('success')
            ->hidden(fn (Review|Contribution $record) => $record->status === Moderation::Approved)
            ->action(fn (Review|Contribution $record) => $record->approve());
    }

    public static function reject(): Action
    {
        return Action::make('reject')
            ->label(__('admin.actions.reject'))
            ->icon(Heroicon::OutlinedXMark)
            ->color('danger')
            ->hidden(fn (Review|Contribution $record) => $record->status === Moderation::Rejected)
            ->schema([
                TextInput::make('reason')
                    ->label(__('admin.fields.reject_reason'))
                    ->helperText(__('admin.help.reject_reason'))
                    ->maxLength(190)
                    ->required(),
            ])
            ->action(fn (Review|Contribution $record, array $data) => $record->reject($data['reason']));
    }

    public static function approveSelected(): BulkAction
    {
        return BulkAction::make('approveSelected')
            ->label(__('admin.actions.approve'))
            ->icon(Heroicon::OutlinedCheck)
            ->action(fn (Collection $records) => $records->each->approve())
            ->deselectRecordsAfterCompletion();
    }
}
