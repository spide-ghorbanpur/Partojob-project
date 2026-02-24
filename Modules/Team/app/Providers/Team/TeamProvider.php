<?php

namespace Modules\Team\Providers\Team;

use Illuminate\Support\ServiceProvider;
use Modules\Team\app\Providers\Team\Services\TeamResourceService;

class TeamProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('TeamResource', TeamResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
