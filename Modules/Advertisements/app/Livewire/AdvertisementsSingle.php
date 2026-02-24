<?php

namespace Modules\Advertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Resume\Models\Resume;

class AdvertisementsSingle extends Component
{
    public $Advertisement;
    public $RelatedAdvertisement = [];
    public $ResumeID = null;
    public $ResumeSend = false;

    public function mount($slug)
    {
        $this->Advertisement = \Modules\Advertisements\Models\Advertisements::select('id', 'company_id', 'title', 'slug', 'job_group_id', 'contract_type_id', 'city_id', 'work_experience_id', 'salaryprice' ,'percase','plan', 'salary_id', 'education_id', 'gender', 'military_id', 'description', 'status', 'published_at', 'expire_at')->where('slug', $slug)->where('status', 'published')->firstOrFail();
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $FileManagerResource = resolve('FileManagerResource');
        $this->Advertisement->avatar = $FileManagerResource->getImage($this->Advertisement->company->avatars_tbl, 'middle', 'assets/images/panel/avatar-company.svg');
        $this->Advertisement->cover = $FileManagerResource->getImage($this->Advertisement->company->cover_tbl, 'cover', 'assets/images/company-cover-3.png');

        if (auth()->check() && auth()->user()->role == 'job_seeker') {
            $this->ResumeID = auth()->user()->resume->id;
            if ($this->Advertisement->resumes()->where('resume_id', $this->ResumeID)->exists()) {
                $this->ResumeSend = true;
            }
        }

        return view('advertisements::advertisements-single',[
            'Advertisement' => $this->Advertisement,
        ]);
    }

    public function sendResume()
    {
        $this->ResumeID = auth()->user()->resume->id;

        if (!$this->Advertisement->resumes()->where('resume_id', $this->ResumeID)->exists()) {
            $this->Advertisement->resumes()->attach($this->ResumeID);
            Toaster::success('رزومه شما با موفقیت ارسال شد.');
            $this->ResumeSend = true;
        } else {
            Toaster::error('رزومه شما قبلا ارسال شده است!');
        }
    }
}
