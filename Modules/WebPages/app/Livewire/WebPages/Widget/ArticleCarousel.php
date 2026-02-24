<?php

namespace Modules\WebPages\Livewire\WebPages\Widget;

use Livewire\Component;
use Modules\Article\Models\Article;

class ArticleCarousel extends Component
{
    public function render(Article $Article)
    {
        $Article = $Article::query()
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->paginate(8);

        $ArticleResource = resolve('ArticleResource');

        return view('webpages::web-pages.widget.article-carousel', [
            'Article' => $ArticleResource->cardResource($Article, 180),
        ]);
    }
}
