<?php

namespace Modules\Article\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;

class ArticleList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $action;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $FileManagerResource = resolve('FileManagerResource');
        $Articles = \Modules\Article\Models\Article::select('id', 'title', 'slug', 'created_at', 'thumbnail')->orderBy('created_at', 'desc')->paginate(20);
        if (count($Articles)) {
            $Articles->transform(function ($Article) use ($FileManagerResource) {
                return [
                    'id' => $Article->id,
                    'title' => $Article->title,
                    'slug' => $Article->slug,
                    'created_at' => \Morilog\Jalali\Jalalian::forge($Article->created_at)->format('H:i - Y/m/d'),
                ];
            });
        }

        return view('article::article.admin.article-list', [
            'articles' => $Articles,
        ]);
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        if (  count($this->items) > 0 && count($this->items)) {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                \Modules\Article\Models\Article::find($key)->delete();

                if (++$i === $numItems) {
                    Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
        }
        return redirect()->to(url()->previous());
    }
}
