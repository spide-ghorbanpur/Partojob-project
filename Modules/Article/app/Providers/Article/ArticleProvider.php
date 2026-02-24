<?php

namespace Modules\Article\Providers\Article;

use Illuminate\Support\ServiceProvider;
use Modules\Article\app\Providers\Article\Services\ArticleResourceService;

class ArticleProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        app()->bind('ArticleResource', ArticleResourceService::class);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}
