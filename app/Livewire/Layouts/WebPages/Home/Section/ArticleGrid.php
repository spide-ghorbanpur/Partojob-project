<?php

namespace App\Livewire\Layouts\WebPages\Home\Section;

use Livewire\Component;

class ArticleGrid extends Component
{
    public $articles;

    public function mount($articles)
    {
        $this->articles = $articles;
    }

    public function render()
    {
        return view('livewire.layouts.web-pages.home.section.article-grid');
    }
}
