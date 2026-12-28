<?php

namespace App\Filament\Widgets;

use App\Enums\RequestStatus;
use App\Filament\Resources\Businesses\BusinessResource;
use App\Filament\Resources\BusinessRequests\BusinessRequestResource;
use App\Filament\Resources\Contributions\ContributionResource;
use App\Filament\Resources\Reports\ReportResource;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Business;
use App\Models\BusinessRequest;
use App\Models\Contribution;
use App\Models\Report;
use App\Models\Review;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Everything that waits for somebody on the team, each one a click away. */
class Waiting extends StatsOverviewWidget
{
    protected static ?int $sort = 0;

    protected function getHeading(): string
    {
        return __('admin.stats.waiting');
    }

    protected function getColumns(): int
    {
        return 5;
    }

    protected function getStats(): array
    {
        return [
            Stat::make(__('admin.models.business_requests'), BusinessRequest::where('status', RequestStatus::New)->count())->url(BusinessRequestResource::getUrl()),
            Stat::make(__('admin.models.reviews'), Review::pending()->count())->url(ReviewResource::getUrl()),
            Stat::make(__('admin.models.contributions'), Contribution::pending()->count())->url(ContributionResource::getUrl()),
            Stat::make(__('admin.models.reports'), Report::open()->count())->url(ReportResource::getUrl()),
            Stat::make(__('admin.filters.recheck'), Business::needsCheck()->count())->url(BusinessResource::getUrl('index', ['filters' => ['recheck' => ['isActive' => true]]])),
        ];
    }
}
