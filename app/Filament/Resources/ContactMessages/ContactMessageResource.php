<?php

namespace App\Filament\Resources\ContactMessages;

use App\Enums\MessageStatus;
use App\Models\ContactMessage;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.site');
    }

    public static function getNavigationBadge(): ?string
    {
        return ContactMessage::where('status', MessageStatus::New)->count() ?: null;
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.message');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.messages');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name')->label(__('admin.fields.name')),
            TextEntry::make('email')->label(__('admin.fields.email'))->copyable(),
            TextEntry::make('message')->label(__('admin.fields.message'))->columnSpanFull()->extraAttributes(['dir' => 'auto', 'style' => 'white-space: pre-line']),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name'))->description(fn (ContactMessage $record) => $record->email)->searchable(['name', 'email']),
                TextColumn::make('message')->label(__('admin.fields.message'))->limit(70),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge(),
                TextColumn::make('created_at')->label(__('admin.fields.received_at'))->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(MessageStatus::class),
            ])
            ->recordActions([
                ViewAction::make()->after(function (ContactMessage $record) {
                    if ($record->status === MessageStatus::New) {
                        $record->update(['status' => MessageStatus::Read]);
                    }
                }),
                Action::make('replied')
                    ->label(__('admin.actions.mark_replied'))
                    ->icon(Heroicon::OutlinedCheck)
                    ->hidden(fn (ContactMessage $record) => $record->status === MessageStatus::Replied)
                    ->action(fn (ContactMessage $record) => $record->update(['status' => MessageStatus::Replied])),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContactMessages::route('/')];
    }
}
