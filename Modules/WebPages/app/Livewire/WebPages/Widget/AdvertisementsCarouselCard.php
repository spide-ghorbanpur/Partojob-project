<?php

namespace Modules\WebPages\Livewire\WebPages\Widget;

use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;
use Morilog\Jalali\Jalalian;

class AdvertisementsCarouselCard extends Component
{
    public function render()
    {
        $AdvertisementsCarouselItems = Advertisements::query()
            ->where('status', 'published')
            ->with(['company', 'city', 'contract', 'salary'])
            ->orderBy('created_at', 'DESC')
            ->paginate(5)
            ->through(function ($ad) {
                $FileManagerResource = resolve('FileManagerResource');
                return [
                    'id' => $ad->id,
                    'title' => $ad->title,
                    'slug' => $ad->slug,
                    'job_group_id' => $ad->job_group_id,
                    'company_name' => $ad->company->name ?? 'نامشخص',
                    'city_name' => $ad->city->name ?? 'نامشخص',
                    'province_name' => $ad->city->province ?? 'نامشخص',
                    'contract_type_name' => $ad->contract->contract_type_name ?? 'نامشخص',
                    'salary_name' => $ad->salary->title ?? 'نامشخص',
                    'salary' => $ad->salary,
                    'salaryprice' => $ad->salaryprice,
                    'gender' => $ad->gender,
                    'avatar' => $FileManagerResource->getImage($ad->company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg'),
                    'status' => $ad->status,
                    'created_at' => Jalalian::forge($ad->created_at)->ago(),
                ];
            });

        return view('webpages::web-pages.widget.advertisements-carousel-card', compact([
            'AdvertisementsCarouselItems'
        ]));
    }
}
