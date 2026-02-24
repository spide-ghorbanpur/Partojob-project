<?php

namespace Modules\Article\Livewire\Comments\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Article\Models\ArticleComments;

class ArticleCommentEdit extends Component
{
    public $form = [];
    public $data;

    public function mount($id)
    {
        $Comment = ArticleComments::findorFail($id);
        $this->form = $Comment->toArray();
    }

    protected function rules()
    {
        if (auth()->check()) {
            $formRules = [
                'form.comment_message' => ['required', 'min:3'],
            ];
        }else{
            $formRules = [
                'form.name' => ['required', 'min:3',],
                'form.email' => ['required', 'email', 'min:3'],
                'form.comment_message' => ['required', 'min:3'],
            ];
        }


        return $formRules;
    }

    protected $validationAttributes = [
        'form.name' => 'نام و نام خانوادگی',
        'form.email' => 'ایمیل',
        'form.comment_message' => 'متن پیام',
    ];

    public function formSubmit()
    {
        $this->validate();
        $Resource = resolve('CommentsResource');
        if ($Resource->update($this->form)) {
            Toaster::success('دیدگاه بروزرسانی شد!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('article::comments.admin.article-comment-edit');
    }
}
