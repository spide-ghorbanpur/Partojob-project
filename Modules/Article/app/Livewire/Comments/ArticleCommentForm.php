<?php

namespace Modules\Article\Livewire\Comments;

use Livewire\Component;
use Masmerise\Toaster\Toaster;

class ArticleCommentForm extends Component
{
    public $id;
    public $form = [];
    public $User = null;
    public $Avatar = null;

    protected function rules()
    {
        if (auth()->check()) {
            $formRules = [
                'form.comment_message' => ['required', 'min:3'],
            ];
        } else {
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

    public function mount()
    {
        if (auth()->check()) {
            $UserData = auth()->user();
            $this->User['fullName'] = $UserData->first_name . ' ' . $UserData->last_name;
            $FileManagerResource = resolve('FileManagerResource');

            if ($UserData->getRoleNames()[0] == 'employer') {
                $this->Avatar = isset($UserData->company->avatars_tbl) ? $FileManagerResource->getPath($UserData->company->avatars_tbl) ?: $FileManagerResource->getPath($UserData->company->avatars_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
            } elseif ($UserData->getRoleNames()[0] == 'job_seeker') {
                $this->Avatar = isset($UserData->resume->avatar_tbl) ? $FileManagerResource->getPath($UserData->resume->avatar_tbl) ?: $FileManagerResource->getPath($UserData->resume->avatar_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
            }else {
                $this->Avatar = asset('assets/images/panel/avatar-sample.svg');

            }
        }
    }

    public function formSubmit()
    {
        $this->validate();

        $this->form['article_id'] = $this->id;
        $Resource = resolve('CommentsResource');
        if ($Resource->create($this->form)) {
            Toaster::success('دیدگاه شما ثبت شد!');
            $this->reset('form');
        }
    }

    public function render()
    {
        return view('article::comments.article-comment-form');
    }
}
