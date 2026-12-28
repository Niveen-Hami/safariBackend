<?php

namespace App\Filament\Resources\Contributions;

use App\Enums\Moderation;
use App\Filament\Actions\Moderate;
use App\Models\Contribution;
use App\Support\PhotoStore;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContributionResource extends Resource
{
    protected static ?string $model = Contribution::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.visitors');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.contribution');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.contributions');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return Contribution::pending()->count() ?: null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'subject']))
            ->columns([
                ImageColumn::make('preview')
                    ->label(__('admin.fields.file'))
                    ->state(fn (Contribution $record) => $record->kind === 'image' ? PhotoStore::thumbPath($record->path) : null)
                    ->disk('public')->imageHeight(80),
                TextColumn::make('kind')->label(__('admin.fields.kind'))->formatStateUsing(fn (string $state) => __('admin.kinds.'.$state))->badge()->color('gray'),
                TextColumn::make('subject.name')->label(__('admin.fields.about'))->description(fn (Contribution $record) => $record->user->name),
                TextColumn::make('caption')->label(__('admin.fields.caption'))->wrap()->placeholder('–'),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge()->description(fn (Contribution $record) => $record->reject_reason),
                TextColumn::make('created_at')->label(__('admin.fields.received_at'))->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(Moderation::class)->default(Moderation::Pending->value),
            ])
            ->recordActions([
                Action::make('look')
                    ->label(__('admin.actions.look'))
                    ->icon(Heroicon::OutlinedEye)
                    ->modalHeading(fn (Contribution $record) => $record->subject->name)
                    ->modalContent(fn (Contribution $record) => view('filament.contribution', ['contribution' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false),
                Moderate::approve(),
                Moderate::reject(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([Moderate::approveSelected()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContributions::route('/')];
    }
}
