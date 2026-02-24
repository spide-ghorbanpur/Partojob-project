<?php

namespace Modules\Utils\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Utils\Providers\Services\CityService;
use Modules\Utils\Providers\Services\ProvinceService;

class ProvinceOrCityProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('provinceResource', ProvinceService::class);
        app()->bind('cityResource', CityService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
