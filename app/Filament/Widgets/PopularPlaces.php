<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Destinations\DestinationResource;
use App\Models\Destination;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class PopularPlaces extends TableWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        $lastMonth = fn (Builder $query) => $query->where('day', '>=', today()->subDays(29)->toDateString());

        return $table
            ->heading(__('admin.stats.popular'))
            ->query(Destination::query()
                ->whereHas('stats', $lastMonth)
                ->withSum(['stats as views' => $lastMonth], 'views')
                ->withSum(['stats as directions' => $lastMonth], 'directions')
                ->orderByDesc('views')
                ->limit(8))
            ->paginated(false)
            ->emptyStateHeading(__('admin.stats.no_visits'))
            ->columns([
                TextColumn::make('name')->label(__('admin.fields.name'))
                    ->url(fn (Destination $record) => DestinationResource::getUrl('edit', ['record' => $record->id])),
                TextColumn::make('views')->label(__('admin.stats.views'))->numeric(),
                TextColumn::make('directions')->label(__('admin.stats.directions'))->numeric(),
            ]);
    }
}
