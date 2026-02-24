<?php

namespace Modules\Article\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleComments extends Model
{
    protected $table = 'article_comments';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'article_id',
        'user_id',
        'name',
        'email',
        'comment_message',
        'status',
        'parent',
    ];

    public $timestamps = true;

    public function article()
    {
        return $this->hasOne(Article::class, 'id', 'article_id')->select('id', 'title');
    }
}
