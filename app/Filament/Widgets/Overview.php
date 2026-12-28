<?php

namespace App\Filament\Widgets;

use App\Enums\MessageStatus;
use App\Models\ContactMessage;
use App\Models\Destination;
use App\Models\DestinationStat;
use App\Models\Notice;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class Overview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $month = DestinationStat::where('day', '>=', today()->subDays(29)->toDateString())
            ->selectRaw('coalesce(sum(views), 0) as views, coalesce(sum(directions), 0) as directions')
            ->first();

        return [
            Stat::make(__('admin.stats.published'), Destination::visible()->count().' / '.Destination::count()),
            Stat::make(__('admin.stats.views'), number_format((int) $month->views))->description(__('admin.stats.last_30')),
            Stat::make(__('admin.stats.directions'), number_format((int) $month->directions))->description(__('admin.stats.last_30')),
            Stat::make(__('admin.stats.notices'), Notice::where('starts_at', '<=', now())->where('ends_at', '>', now())->count()),
            Stat::make(__('admin.stats.unread'), ContactMessage::where('status', MessageStatus::New)->count()),
        ];
    }
}
