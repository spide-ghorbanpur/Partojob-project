<?php

namespace Modules\WebPages\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\WebPages\Providers\Services\WebPagesResourceService;

class WebPagesProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('WebPageResource', WebPagesResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
