<?php

namespace Modules\Advertisements\Providers\Advertisements;

use Illuminate\Support\ServiceProvider;
use Modules\Advertisements\app\Providers\Advertisements\Services\AdvertisementsResourceService;

class AdvertisementsProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('AdvertisementsResource', AdvertisementsResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
