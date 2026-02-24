<?php

namespace Modules\StatisticsCenter\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\StatisticsCenter\app\Providers\Services\StatisticsCenterResourceService;

class StatisticsCenterResourcesProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('StatisticsCenterResource', StatisticsCenterResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
