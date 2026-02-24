<?php

namespace Modules\Article\Livewire\Comments\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Article\Models\ArticleComments;

class ArticleCommentsList extends Component
{
    public $action;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $CommentResource = resolve('CommentsResource');
        $comments = ArticleComments::orderBy('created_at', 'desc')->paginate(20);
        $comments->getCollection()->transform(function ($item) use ($CommentResource) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'email' => $item->email,
                'article_id' => $item->article_id,
                'article' => \Illuminate\Support\Str::limit(htmlspecialchars(trim(strip_tags($item->article->title))), 30, '...'),
                'comment_message' => \Illuminate\Support\Str::limit(htmlspecialchars(trim(strip_tags($item->comment_message))), 70, '...'),
                'status' => $CommentResource->translateStatus($item->status),
                'created_at' => \Morilog\Jalali\Jalalian::forge($item->created_at)->format('H:i - Y/m/d'),
            ];
        });

        return view('article::comments.admin.article-comments-list', [
            'comments' => $comments
        ]);
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        if (isset($this->action) && $this->action['value'] === 'delete' && count($this->items) > 0 && count($this->items)) {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                ArticleComments::find($key)->delete();

                if (++$i === $numItems) {
                    Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
        }
        return redirect()->to(url()->previous());
    }
}
