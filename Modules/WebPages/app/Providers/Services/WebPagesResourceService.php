<?php

namespace Modules\WebPages\Providers\Services;

use App\Models\User;
use Morilog\Jalali\Jalalian;

class WebPagesResourceService
{
    public function tallCard($data)
    {
        if (count($data)) {
            $FileManagerResource = resolve('FileManagerResource');

            $data->transform(function ($item) use ($FileManagerResource) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'slug' => $item->slug,
                    'thumbnail' => $FileManagerResource->getPath($item->thumbnail_tbl),
                    'type' => isset($item->type) ? $item->type : '',
                ];
            });
            return $data;
        } else {
            return [];
        }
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
                    'category' => $item->category->first()->title,
                    'author' => User::find($item->user_id)->first_name . ' ' . User::find($item->user_id)->last_name,
                    'type' => isset($item->type) ? $item->type : '',
                ];
            });
            return $data;
        } else {
            return [];
        }
    }
}
