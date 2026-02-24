<?php

namespace Modules\RatingSystem\Livewire;

use Livewire\Component;

class RatingSystem extends Component
{
    public $target_id;
    public $target_type;
    public $rating = null;

    public function mount()
    {
        $RatingResource = resolve('RatingSystemResource');
        $this->rating = $RatingResource->checkRating($this->target_id, $this->target_type);
        if ($this->rating['rateCount']) {
            $this->rating['rating'] = $this->rating['rating'] / $this->rating['rateCount'];
        }
    }

    public function render()
    {
        return view('ratingsystem::rating-system');
    }

    public function storeRating($rate)
    {
        if ($rate >= 1 && $rate <= 5) {
            $StatisticsResource = resolve('StatisticsCenterResource');
            $visitor = $StatisticsResource->checkVisitor($this->target_id, $this->target_type, 'rating', 1);
            if (!$visitor) {
                if (\Modules\RatingSystem\Models\RatingSystem::create([
                    'target_id' => $this->target_id,
                    'target_type' => $this->target_type,
                    'rate' => $rate,
                ])) {
                    $RatingResource = resolve('RatingSystemResource');
                    $this->rating = $RatingResource->checkRating($this->target_id, $this->target_type);
                    if ($this->rating['rateCount']) {
                        $this->rating['rating'] = $this->rating['rating'] / $this->rating['rateCount'];
                    }
                }
            }
        }
    }
}
