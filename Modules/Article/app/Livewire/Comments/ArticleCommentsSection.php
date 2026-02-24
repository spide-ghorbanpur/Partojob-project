<?php

namespace Modules\Article\Livewire\Comments;

use App\Models\User;
use Livewire\Component;
use Modules\Article\Models\ArticleComments;

class ArticleCommentsSection extends Component
{
    public $id;

//    public $Comments;

    public function mount()
    {
    }

    public function render()
    {
        $Comments = ArticleComments::where('article_id', $this->id)->where('status', 'published')->orderBy('created_at', 'desc')->get();
        $Comments->transform(function ($item) {
            $FileManagerResource = resolve('FileManagerResource');
            if ($item->user_id) {
                if ($UserData = User::find($item->user_id)) {
                    if ($UserData->getRoleNames()[0] == 'employer') {
                        $item->Avatar = isset($UserData->company->avatars_tbl) ? $FileManagerResource->getPath($UserData->company->avatars_tbl) ?: $FileManagerResource->getPath($UserData->company->avatars_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
                    } elseif ($UserData->getRoleNames()[0] == 'job_seeker') {
                        $item->Avatar = isset($UserData->resume->avatar_tbl) ? $FileManagerResource->getPath($UserData->resume->avatar_tbl) ?: $FileManagerResource->getPath($UserData->resume->avatar_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
                    }
                }
            }

            return [
                'id' => $item->id,
                'name' => $item->name,
                'comment_message' => $item->comment_message,
                'avatar' => $item->user_id && isset($item->Avatar) ? $item->Avatar : asset('assets/images/panel/avatar-sample.svg'),
                'created_at' => \Morilog\Jalali\Jalalian::forge($item->created_at)->format('Y/m/d'),
            ];
        });

        return view('article::comments.article-comments-section', ['Comments' => $Comments]);
    }
}
