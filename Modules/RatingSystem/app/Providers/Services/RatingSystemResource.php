<?php

namespace Modules\RatingSystem\app\Providers\Services;

use Modules\RatingSystem\Models\RatingSystem;

class RatingSystemResource
{
    public function checkRating($target_id, $target_type)
    {
        $Rating = RatingSystem::where('target_id', $target_id)->where('target_type', $target_type)->get()->pluck('rate')->toArray();
        $RateCalculate = 0;
        foreach ($Rating as $item) {
            $RateCalculate += $item;
        }
        return (['rating' => $RateCalculate, 'rateCount' => count($Rating)]);
    }
}
