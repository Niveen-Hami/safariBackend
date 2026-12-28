<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Destinations\DestinationResource;
use App\Models\Destination;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UnfinishedPlaces extends TableWidget
{
    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        $unfinished = Destination::with(['media', 'categories'])->get()
            ->filter(fn (Destination $destination) => $destination->gaps() !== [])
            ->modelKeys();

        return $table
            ->heading(__('admin.stats.unfinished'))
            ->query(Destination::query()->with(['media', 'categories'])->whereKey($unfinished)->latest('updated_at'))
            ->paginated([5])
            ->emptyStateHeading(__('admin.stats.all_done'))
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name'))
                    ->url(fn (Destination $record) => DestinationResource::getUrl('edit', ['record' => $record->id])),
                TextColumn::make('gaps')
                    ->label(__('admin.stats.missing'))
                    ->state(fn (Destination $record) => $record->gaps())
                    ->formatStateUsing(fn (string $state) => __('admin.gaps.'.$state))
                    ->badge()->color('warning')->wrap(),
            ]);
    }
}
