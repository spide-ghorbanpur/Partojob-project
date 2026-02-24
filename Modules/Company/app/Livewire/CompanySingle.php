<?php

namespace Modules\Company\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;
use Modules\Company\Models\Company;

class
CompanySingle extends Component
{
    public $Company;
    public $Advertisements;

    public function mount($slug)
    {
        $this->Company = Company::where("slug", $slug)->firstOrFail();

        $FileManagerResource = resolve('FileManagerResource');
        $this->Company->cover = $FileManagerResource->getImage($this->Company->cover_tbl, 'cover', 'assets/images/company-cover-3.png?v=1');
        $this->Company->avatar = $FileManagerResource->getImage($this->Company->avatars_tbl, 'side_avatar', 'assets/images/panel/avatar-company.svg');

        if ($this->Company->website) {
            $clean = preg_replace('/^https?:\/\//i', '', $this->Company->website);
            $clean = preg_replace('/^www\./i', '', $clean);
            $clean = explode('/', $clean)[0];
            $this->Company->website_show = rtrim($clean, '/');
        }

        $this->Advertisements = Advertisements::where('company_id', $this->Company->id)->where('status', 'published')->orderBy('created_at', 'DESC')->get()->take(6);
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        return view('company::company-single');
    }
}
