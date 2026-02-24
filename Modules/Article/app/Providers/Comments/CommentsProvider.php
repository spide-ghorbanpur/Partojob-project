<?php

namespace Modules\Article\Providers\Comments;

use Illuminate\Support\ServiceProvider;
use Modules\Article\app\Providers\Comments\Services\CommentsResourceService;

class CommentsProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('CommentsResource', CommentsResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
