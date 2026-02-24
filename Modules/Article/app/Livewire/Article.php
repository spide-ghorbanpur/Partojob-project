<?php

namespace Modules\Article\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Article\Models\Article as ArticleModel;
use Modules\Article\Models\Category;

class Article extends Component
{
    use WithPagination;

    public $category;

    public function mount($categorySlug = null)
    {
        if ($categorySlug) {
            $this->category = Category::where('slug', $categorySlug)->firstOrFail();
        } else {
            $this->category = null;
        }
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $ArticleResource = resolve('ArticleResource');

        if ($this->category) {
            $categoryIds = Category::where('id', $this->category->id)->orWhere('parent', $this->category->id)->pluck('id');
            $articles = ArticleModel::whereHas('category', function ($query) use ($categoryIds) {
                $query->whereIn('category.id', $categoryIds);
            })->paginate(8);
        } else {
            $articles = ArticleModel::paginate(9);
        }

        $this->dispatch('refresh');
        $articles = $ArticleResource->cardResource($articles, 200);

        return view('article::article.article', [
            'articles' => $articles,
            'category' => $this->category,
        ]);
    }
}
