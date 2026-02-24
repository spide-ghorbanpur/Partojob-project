<?php

namespace Modules\FileManager\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\FileManager\app\Providers\Services\FileManagerResourceService;

class FileManagerCustomProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('FileManagerResource', FileManagerResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
