<?php

namespace Modules\Article\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Article\Models\Article;
use Modules\Article\Models\Category;
use Modules\PageBuilder\Models\PageBuilder;
use Modules\Visa\Models\VisaCategory;

class SingleArticle extends Component
{
    public $data;
    public $previous = null;
    public $next = null;

    public function mount($slug)
    {
        $FileManagerResource = resolve('FileManagerResource');
        $this->data = Article::where('slug', $slug)->where('status', 'published')->first();

        $this->previous = Article::where('id', '<', $this->data->id)->where('status', 'published')
            ->orderBy('id', 'desc')->select('id', 'slug', 'title')
            ->first();

        $this->next = Article::where('id', '>', $this->data->id)->where('status', 'published')
            ->orderBy('id', 'asc')->select('id', 'slug', 'title')
            ->first();

        $this->data['thumbnail'] = $FileManagerResource->getPath($this->data['thumbnail_tbl']);

        if ($this->data['user_id']) {
            $this->data['author'] = User::find($this->data['user_id'])->first_name . ' ' . User::find($this->data['user_id'])->last_name;
        }
        if ($this->data['updated_at']) {
            $this->data['updated_at_ago'] = \Morilog\Jalali\Jalalian::fromCarbon($this->data['updated_at'])->ago();
        }

        $this->data['desc'] = \Illuminate\Support\Str::limit(htmlspecialchars(trim(html_entity_decode(strip_tags($this->data['content_text'])))), 470, '...');

        $this->data['comment_count'] = \Modules\Article\Models\ArticleComments::where('article_id', $this->data['id'])->where('status', 'published')->count();

        $this->data['category'] =  $this->data->category->first()  ? $this->data->category->first() : '';


        /* Article Visit */
        $StatisticsResource = resolve('StatisticsCenterResource');
        $StatisticsResource->visit($this->data['id'], 'article');
        $this->data['visitor'] = $this->data['visitor']['visitor'];
    }

    public function goToArticle($slug)
    {
        $this->dispatchBrowserEvent('turbo-navigate', ['url' => '/article/' . $slug]);
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $this->dispatch('refresh');
        return view('article::article.single-article');
    }
}
