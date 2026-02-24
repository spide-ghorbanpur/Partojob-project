<?php

namespace Modules\Article\Providers\Category;

use Illuminate\Support\ServiceProvider;
use Modules\Article\app\Providers\Category\Services\ArticleCategoryResourceService;

class ArticleCategoryProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('ArticleCategoryResource', ArticleCategoryResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
