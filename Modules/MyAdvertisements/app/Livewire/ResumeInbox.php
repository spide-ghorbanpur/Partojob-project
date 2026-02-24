<?php

namespace Modules\MyAdvertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;
use Morilog\Jalali\Jalalian;

class ResumeInbox extends Component
{
    public $Advertisement;
    public $formattedResumes = [];

    public function mount($id)
    {
        $this->Advertisement = Advertisements::with(['resumes.user', 'resumes.avatars_tbl']) // بارگذاری روابط
        ->select('id', 'title', 'slug', 'status')
            ->findOrFail($id);

        $this->Advertisement->all_resumes = $this->Advertisement->resumes->count();
        $this->Advertisement->not_reviewed_resumes = $this->Advertisement->resumes->where('status', 'not-reviewed')->count();
        $this->Advertisement->pending_resumes = $this->Advertisement->resumes->where('status', 'pending')->count();
        $this->Advertisement->accepted_resumes = $this->Advertisement->resumes->where('status', 'accepted')->count();
        $this->Advertisement->rejected_resumes = $this->Advertisement->resumes->where('status', 'rejected')->count();

        $this->formattedResumes = $this->Advertisement->resumes->map(function ($Resume) {
            $FileManagerResource = resolve('FileManagerResource');
            return [
                'id' => $Resume->id,
                'full_name' => $Resume->user->first_name . ' ' . $Resume->user->last_name,
                'job_title' => $Resume->job_title,
                'gender' => $Resume->gender ?: 'ثبت نشده',
                'avatar' => $Resume->avatars_tbl ? $FileManagerResource->getPath($Resume->avatars_tbl) : asset('assets/images/panel/avatar-sample.svg'),
                'status_handle' => $this->statusTranslate($Resume->pivot->status),
                'created_at' => Jalalian::forge($Resume->pivot->created_at)->ago(),
            ];
        })->toArray();
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('myadvertisements::resume-inbox');
    }

    private function statusTranslate($status)
    {
        switch ($status) {
            case 'not-reviewed':
                return [
                    'title' => 'بررسی نشده',
                    'color' => '#187bcb'
                ];
            case 'pending':
                return [
                    'title' => 'تعیین وضعیت نشده',
                    'color' => '#a16b22'
                ];
            case 'accepted':
                return [
                    'title' => 'تایید برای مصاحبه',
                    'color' => '#0d7e3c'
                ];
            case 'rejected':
                return [
                    'title' => 'رد شده',
                    'color' => '#0d7e3c'
                ];
            default:
                return [
                    'title' => $status,
                    'color' => '#044a83'
                ];
        }
    }
}
