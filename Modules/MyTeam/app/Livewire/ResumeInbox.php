<?php

namespace Modules\MyTeams\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Teams\Models\Teams;
use Morilog\Jalali\Jalalian;

class ResumeInbox extends Component
{
    public $Team;
    public $formattedResumes = [];

    public function mount($id)
    {
        $this->Team = Team::with(['resumes.user', 'resumes.avatars_tbl']) // بارگذاری روابط
        ->select('id', 'title', 'slug', 'status')
            ->findOrFail($id);

        $this->Team->all_resumes = $this->Team->resumes->count();
        $this->Team->not_reviewed_resumes = $this->Team->resumes->where('status', 'not-reviewed')->count();
        $this->Team->pending_resumes = $this->Team->resumes->where('status', 'pending')->count();
        $this->Team->accepted_resumes = $this->Team->resumes->where('status', 'accepted')->count();
        $this->Team->rejected_resumes = $this->Team->resumes->where('status', 'rejected')->count();

        $this->formattedResumes = $this->Team->resumes->map(function ($Resume) {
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
        return view('myteams::resume-inbox');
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
