<?php

namespace Modules\Article\app\Providers\Comments\Services;

use Modules\Article\Models\ArticleComments;

class CommentsResourceService
{
    public function create($Data)
    {
        if (auth()->check()) {
            $Data['user_id'] = auth()->user()->id;
            $Data['name'] = auth()->user()->first_name . ' ' . auth()->user()->last_name;
            $Data['email'] = auth()->user()->email;
            $Data['status'] = 'pending';
        }

        return ArticleComments::create($Data);
    }

    public function update($Data)
    {
        if (isset($Data['status'])) {
            if (is_array($Data['status'])) {
                $Data['status'] = $Data['status']['value'];
            }
        }

        $Model = ArticleComments::find($Data['id']);
        return $Model->update($Data);
    }

    public function translateStatus($status)
    {
        return match ($status) {
            'pending' => 'در انتظار تایید',
            'published' => 'تایید شد',
            'reject' => 'رد شد',
        };
    }
}
