<?php

namespace Modules\RatingSystem\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\RatingSystem\app\Providers\Services\RatingSystemResource;

class RatingSystemResourceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('RatingSystemResource', RatingSystemResource::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
