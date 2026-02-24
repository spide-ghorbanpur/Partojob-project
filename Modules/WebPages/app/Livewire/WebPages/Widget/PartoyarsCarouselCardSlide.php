<?php

namespace Modules\WebPages\Livewire\WebPages\Widget;

use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;
use Modules\Partoyar\Models\Partoyarjs;
use Morilog\Jalali\Jalalian;

class PartoyarsCarouselCardSlide extends Component
{
    public function render()
    {
        $lists = Partoyarjs::query()
            ->where('status', 1)
            ->orderBy('created_at', 'DESC')
            ->paginate(50)
            ->through(function ($ad) {
                $FileManagerResource = resolve('FileManagerResource');
                return [
                    'id' => $ad->id,
                    'title' => $ad->title,
                    'slug' => $ad->slug,
                    'date_from' => $ad->date_from ?? '-',
                    'date_to' => $ad->date_to ?? '-',
                    'time_from' => $ad->time_from ?? '-',
                    'time_to' => $ad->time_to ?? '-',
                    'price' => $ad->price ?? 0,
                    'description' => $ad->description ?? '-',
                    'percace' => $ad->percace ==1 ? 'دارد' : 'ندارد',
                    'company_name' => $ad->user->company->name ?? 'نامشخص',
                    'avatar' => $FileManagerResource->getImage($ad->user->company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg'),
                    'created_at' => Jalalian::forge($ad->created_at)->ago(),
                ];
            });

        return view('webpages::web-pages.widget.partoyars-carousel-card', compact([
            'lists'
        ]));
    }
}
