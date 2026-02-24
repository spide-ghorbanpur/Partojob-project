<?php

namespace Modules\Article\app\Providers\Article\Services;

use App\Models\User;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Modules\Article\Models\Article;
use Modules\FileManager\Http\Controllers\FileManagerController;
use Morilog\Jalali\Jalalian;

class ArticleResourceService
{
    public function create($Data)
    {

        if (!empty($Data['slug'])) {
            $Data['slug'] = SlugService::createSlug(\Modules\Article\Models\Article::class, 'slug', strtolower($Data['slug']));
        } else {
            $Data['slug'] = SlugService::createSlug(\Modules\Article\Models\Article::class, 'slug', strtolower($Data['title']));
        }
        if (!isset($Data['status'])) {
            $Data['status'] = 'published';
            $Data['published_at'] = date('Y-m-d H:i:s');
        } else {
            if (is_array($Data['status'])) {
                $Data['status'] = $Data['status']['value'];
            }
        }
        if (isset($Data['post_type']) && is_array($Data['post_type'])) {
            $Data['post_type'] = $Data['post_type']['value'];
        }
        if ($Data['status'] === 'published') {
            $Data['published_at'] = date('Y-m-d H:i:s');
        }
        $categoryIds = [];
        if (isset($Data['category'])) {
            $categoryIds = is_array($Data['category'])
                ? $Data['category']
                : json_decode($Data['category']);
        }

        if (isset($Data['category'])) {
            if (is_array($Data['category'])) {
                foreach ($Data['category'] as $category) {
                    $Data['category'] = $category;
                }
            }
        }

        if (isset($Data['thumbnail'])) {
            $Data['thumbnail'] = FileManagerController::FileUploader($Data['thumbnail'], 'article/thumbnail', [
                [770, 450, 'fit', 'thumbnail'],
                [1540, 900, 'fit', 'thumbnail@2x'],
                [420, 240, 'fit', 'card'],
                [840, 480, 'fit', 'card@2x'],
            ]);
        }

        $Data['user_id'] = auth()->id();

        if ($Article = Article::create($Data)) {
            if (!empty($categoryIds)) {
                $Article->Category()->sync($categoryIds);
            } else {
                $Article->Category()->detach();
            }
        }

        return $Article;
    }

    public function update($Data)
    {
        $Data['created_at'] = null;
        $Data['updated_at'] = null;

        if (!isset($Data['status'])) {
            $Data['status'] = 'published';
            $Data['published_at'] = date('Y-m-d H:i:s');
        } else {
            if (is_array($Data['status'])) {
                $Data['status'] = $Data['status']['value'];
            }
        }
        if ($Data['status'] === 'published') {
            $Data['published_at'] = date('Y-m-d H:i:s');
        }
        if (isset($Data['post_type']) && is_array($Data['post_type'])) {
            $Data['post_type'] = $Data['post_type']['value'];
        }

        $categoryIds = [];
        if (isset($Data['category'])) {
            $categoryIds = is_array($Data['category'])
                ? $Data['category']
                : json_decode($Data['category']);
        }


        if (isset($Data['category'])) {
            if (is_array($Data['category'])) {
                foreach ($Data['category'] as $category) {
                    $Data['category'] = $category;
                }
            }
        }
        if (isset($Data['thumbnail'])) {
            $Data['thumbnail'] = FileManagerController::FileUploader($Data['thumbnail'], 'article/thumbnail', [
                [770, 450, 'fit', 'thumbnail'],
                [1540, 900, 'fit', 'thumbnail@2x'],
                [420, 240, 'fit', 'card'],
                [840, 480, 'fit', 'card@2x'],
            ]);
        } else {
            unset($Data['thumbnail']);
        }

        $Model = Article::find($Data['id']);

        if (empty($Data['slug'])) {
            $Data['slug'] = SlugService::createSlug(\Modules\Article\Models\Article::class, 'slug', strtolower($Data['title']));
        } else {
            if ($Model['slug'] != $Data['slug']) {
                $Data['slug'] = SlugService::createSlug(\Modules\Article\Models\Article::class, 'slug', strtolower($Data['slug']));
            }
        }

        if ($Model->update($Data)) {
            if (!empty($categoryIds)) {
                $Model->Category()->sync($categoryIds);
            } else {
                $Model->Category()->detach();
            }
        }


        return $Model;
    }

    public function translateStatus($status)
    {
        return match ($status) {
            'published' => 'منتشر شده',
            'draft' => 'پیش نویس',
        };
    }

    public function cardResource($data, $content_length = 140)
    {
        if (count($data)) {
            $FileManagerResource = resolve('FileManagerResource');
            $RatingResource = resolve('RatingSystemResource');

            $data->transform(function ($item) use ($FileManagerResource, $content_length, $RatingResource) {
                $rating = $RatingResource->checkRating($item->id, 'article');
                if ($rating['rateCount']) {
                    $rating['rating'] = $rating['rating'] / $rating['rateCount'];
                }

                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'rating' => $rating['rating'],
                    'rateCount' => $rating['rateCount'],
                    'published_at' => Jalalian::forge($item->published_at)->format('Y/m/d'),
                    'content_text' => \Illuminate\Support\Str::limit(htmlspecialchars(trim(html_entity_decode(strip_tags($item->content_text)))), $content_length, '...'),
                    'thumbnail' => $FileManagerResource->getPath($item->thumbnail_tbl),
                    'category' => isset($item->category->first()->title) ? $item->category->first()->title : '',
                    'author' => User::find($item->user_id)->first_name . ' ' . User::find($item->user_id)->last_name,
                    'visitor' => isset($item->visitor) && isset($item->visitor->visitor) ? $item->visitor->visitor : 0,
                    'watch_time' => $item->watch_time,
                ];
            });
            return $data;
        } else {
            return [];
        }
    }
}
