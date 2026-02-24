<?php

namespace Modules\MyAdvertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;

class MyAdvertisementsList extends Component
{
    #[Layout('layouts.panel.master')]
    public function render()
    {
        $Advertisements = Advertisements::where('company_id', auth()->user()->company->id)->orderBy('created_at', 'DESC')->paginate(20);
        if (count($Advertisements)) {
            $Advertisements->transform(function ($Advertisements) {
                return [
                    'id' => $Advertisements->id,
                    'title' => $Advertisements->title,
                    'slug' => $Advertisements->slug,
                    'status' => $Advertisements->status,
                    'all_resumes' => $Advertisements->resumes()->count(),
                    'not_reviewed_resumes' => $Advertisements->resumes()->where('status', 'not-reviewed')->count(),
                    'reviewed_resumes' => $Advertisements->resumes()->where('status', 'reviewed')->count(),
                    'accepted_resumes' => $Advertisements->resumes()->where('status', 'accepted')->count(),
                    'status_handle' => $this->statusTranslate($Advertisements->status),
                    'expire_at' => round(now()->diffInDays($Advertisements->expire_at)),
                ];
            });
        }

        return view('myadvertisements::my-advertisements-list', [
            'Advertisements' => $Advertisements
        ]);
    }

    private function statusTranslate($status)
    {
        switch ($status) {
            case 'pre_publishing':
                return [
                    'title' => 'در انتظار انتشار',
                    'color' => '#e68e19'
                ];
            case 'draft':
                return [
                    'title' => 'پیش نویس',
                    'color' => '#586b79'
                ];
            case 'disabled':
                return [
                    'title' => 'غیرفعال',
                    'color' => '#586b79'
                ];
            case 'published':
                return [
                    'title' => 'منتشر شده',
                    'color' => '#044a83'
                ];
            case 'expired':
                return [
                    'title' => 'منقضی شده',
                    'color' => '#b61818'
                ];
            default:
                return [
                    'title' => $status,
                    'color' => '#044a83'
                ];
        }
    }
}
