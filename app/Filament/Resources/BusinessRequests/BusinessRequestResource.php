<?php

namespace App\Filament\Resources\BusinessRequests;

use App\Enums\RequestStatus;
use App\Filament\Resources\Businesses\BusinessResource;
use App\Models\BusinessRequest;
use App\Support\Phone;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BusinessRequestResource extends Resource
{
    protected static ?string $model = BusinessRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInboxArrowDown;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string
    {
        return __('admin.groups.visitors');
    }

    public static function getModelLabel(): string
    {
        return __('admin.models.business_request');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.models.business_requests');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return BusinessRequest::where('status', RequestStatus::New)->count() ?: null;
    }

    public static function infolist(Schema $schema): Schema
    {
        $entry = fn (string $name, string $label) => TextEntry::make($name)->label($label)->placeholder('–')->extraAttributes(['dir' => 'auto']);

        return $schema->columns(2)->components([
            $entry('business_name', __('admin.fields.name')),
            $entry('type.name', __('admin.models.business_type')),
            $entry('governorate.name', __('admin.models.governorate')),
            $entry('destination.name', __('admin.fields.near')),
            $entry('description', __('admin.fields.description'))->columnSpanFull()->extraAttributes(['dir' => 'auto', 'style' => 'white-space: pre-line']),
            $entry('address', __('admin.fields.address')),
            $entry('map_url', __('admin.fields.map_url'))->limit(40)->url(fn (BusinessRequest $record) => $record->map_url, true),
            $entry('contact_name', __('admin.fields.contact_name')),
            $entry('phone', __('admin.fields.phone'))->copyable(),
            $entry('email', __('admin.fields.email'))->copyable(),
            $entry('website', __('admin.fields.website'))->url(fn (BusinessRequest $record) => $record->website, true),
            ImageEntry::make('photos')
                ->label(__('admin.fields.media'))
                ->state(fn (BusinessRequest $record) => $record->media->pluck('path')->all())
                ->disk('public')->imageHeight(140)
                ->columnSpanFull(),
            $entry('notes', __('admin.fields.notes'))->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['type', 'governorate', 'destination', 'media']))
            ->columns([
                TextColumn::make('business_name')->label(__('admin.fields.name'))->description(fn (BusinessRequest $record) => $record->type->name.' · '.$record->governorate->name)->searchable(),
                TextColumn::make('contact_name')->label(__('admin.fields.contact_name'))->description(fn (BusinessRequest $record) => $record->phone)->searchable(['contact_name', 'phone']),
                TextColumn::make('status')->label(__('admin.fields.status'))->badge(),
                TextColumn::make('created_at')->label(__('admin.fields.received_at'))->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('admin.fields.status'))->options(RequestStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make([
                    Action::make('whatsapp')
                        ->label(__('admin.actions.whatsapp'))
                        ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                        ->url(fn (BusinessRequest $record) => 'https://wa.me/'.Phone::international($record->phone), true),
                    self::contacted(),
                    self::accept(),
                    self::reject(),
                    Action::make('business')
                        ->label(__('admin.actions.open_business'))
                        ->icon(Heroicon::OutlinedBuildingStorefront)
                        ->visible(fn (BusinessRequest $record) => $record->business_id !== null)
                        ->url(fn (BusinessRequest $record) => BusinessResource::getUrl('edit', ['record' => $record->business_id])),
                    DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageBusinessRequests::route('/')];
    }

    private static function contacted(): Action
    {
        return Action::make('contacted')
            ->label(__('admin.actions.mark_contacted'))
            ->icon(Heroicon::OutlinedPhone)
            ->visible(fn (BusinessRequest $record) => $record->isOpen())
            ->fillForm(fn (BusinessRequest $record) => ['notes' => $record->notes])
            ->schema([Textarea::make('notes')->label(__('admin.fields.notes'))->helperText(__('admin.help.notes'))->maxLength(2000)])
            ->action(fn (BusinessRequest $record, array $data) => $record->update($data + ['status' => RequestStatus::Contacted]));
    }

    private static function accept(): Action
    {
        return Action::make('accept')
            ->label(__('admin.actions.accept'))
            ->icon(Heroicon::OutlinedCheck)
            ->color('success')
            ->visible(fn (BusinessRequest $record) => $record->isOpen())
            ->requiresConfirmation()
            ->modalDescription(__('admin.help.accept'))
            ->action(fn (BusinessRequest $record, Action $action) => $action->redirect(BusinessResource::getUrl('edit', ['record' => $record->accept()->id])));
    }

    private static function reject(): Action
    {
        return Action::make('reject')
            ->label(__('admin.actions.reject'))
            ->icon(Heroicon::OutlinedXMark)
            ->color('danger')
            ->visible(fn (BusinessRequest $record) => $record->isOpen())
            ->fillForm(fn (BusinessRequest $record) => ['notes' => $record->notes])
            ->schema([Textarea::make('notes')->label(__('admin.fields.notes'))->helperText(__('admin.help.notes'))->maxLength(2000)])
            ->action(fn (BusinessRequest $record, array $data) => $record->update($data + ['status' => RequestStatus::Rejected]));
    }
}
