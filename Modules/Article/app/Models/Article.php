<?php

namespace Modules\Article\Models;

use App\Models\User;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Article\Models\Category;
use Modules\Article\Services\ReadingTimeService;
use Modules\FileManager\Models\FileManager;
use Modules\StatisticsCenter\Models\StatisticsCenter;


class Article extends Model
{
    use Sluggable;

    protected $table = 'article';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'content_text',
        'description',
        'thumbnail',
        'video_cover',
        'video_url',
        'video_duration',
        'post_type',
        'status',
        'published_at',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['slug']
            ]
        ];
    }

    protected static function booted()
    {
        static::saving(function (Article $article) {
            if ($article->isDirty('content_text')) {
                $service = app(ReadingTimeService::class);
                $article->watch_time = $service->calculate($article->content_text);
            }
        });
    }

    public function visitor()
    {
        return $this->hasOne(StatisticsCenter::class, 'target_id', 'id')->select('visitor');
    }

    public function category()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getCategory()
    {
        return $this->belongsTo(Category::class);
    }

    public function thumbnail_tbl()
    {
        return $this->hasOne(FileManager::class, 'id', 'thumbnail')->select('file_name', 'used', 'file_type', 'sizes');
    }

    public function video_cover_tbl()
    {
        return $this->hasOne(FileManager::class, 'id', 'video_cover')->select('file_name', 'used', 'file_type', 'sizes');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
