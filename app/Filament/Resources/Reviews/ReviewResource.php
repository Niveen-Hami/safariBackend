<?php

namespace App\Filament\Resources\Reviews;

use App\Enums\Moderation;
use App\Filament\Actions\Moderate;
use App\Models\Review;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.visitors');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.review');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.reviews');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Review::pending()->count() ?: null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'subject']))
            ->columns([
                TextColumn::make('subject.name')->label(__('admin.fields.about'))->description(fn (Review $record) => $record->user->name),
                TextColumn::make('rating')->label(__('admin.fields.rating'))->suffix(' / 5')->sortable(),
                TextColumn::make('body')->label(__('admin.fields.body'))->wrap()->lineClamp(4)->placeholder('–')->extraAttributes(['dir' => 'auto']),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge()->description(fn (Review $record) => $record->reject_reason),
                TextColumn::make('updated_at')->label(__('admin.fields.received_at'))->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(Moderation::class)->default(Moderation::Pending->value),
            ])
            ->recordActions([
                Moderate::approve(),
                Moderate::reject(),
                ActionGroup::make([
                    Action::make('reply')
                        ->label(__('admin.actions.reply'))
                        ->icon(Heroicon::OutlinedChatBubbleLeft)
                        ->fillForm(fn (Review $record) => ['reply' => $record->reply])
                        ->schema([Textarea::make('reply')->label(__('admin.fields.reply'))->helperText(__('admin.help.reply'))->maxLength(1000)])
                        ->action(fn (Review $record, array $data) => $record->update($data)),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([Moderate::approveSelected()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageReviews::route('/')];
    }
}
