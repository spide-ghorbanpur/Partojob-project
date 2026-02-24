<?php
namespace Modules\Partoyar\Livewire\Webpage; // اصلاح شد

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\FileManager\Http\Controllers\FileManagerController;
use Modules\Partoyar\Models\Partoyar_rel;
use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\City\Models\City;
use Modules\ContractType\Models\ContractType;
use Modules\Education\Models\Education;
use Modules\JobGroup\Models\JobGroup;
use Modules\Military\Models\Military;
use Modules\Salary\Models\Salary;
use Modules\WorkExperience\Models\WorkExperience;
use Morilog\Jalali\Jalalian;

class Single extends Component
{
    public $data;
    public $previous = null;
    public $next = null;

    public function mount($slug)
    {
        $ad = Partoyarjs::where('slug', $slug)->first();
        $FileManagerResource = resolve('FileManagerResource');
        $this->data =   [
            'id' => $ad->id,
            'title' => $ad->title,
            'slug' => $ad->slug,
            'date_from' => $ad->date_from ?? '-',
            'date_to' => $ad->date_to ?? '-',
            'time_from' => $ad->time_from ?? '-',
            'time_to' => $ad->time_to ?? '-',
            'price' => $ad->price ?? 0,
            'job_group_id' => $ad->job_group_id ?? 0,
            'description' => $ad->description ?? '-',
            'percace' => $ad->percace ==1 ? 'دارد' : 'ندارد',
            'company_name' => $ad->user->company->name ?? 'نامشخص',
            'company_id' => $ad->user->company->id ?? 0,
            'avatar' => $FileManagerResource->getImage($ad->user->company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg'),
            'created_at' => Jalalian::forge($ad->created_at)->ago(),
        ] ;
    }

    public function goToArticle($slug)
    {
        $this->dispatchBrowserEvent('turbo-navigate', ['url' => '/article/' . $slug]);
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $this->dispatch('refresh');
        return view('partoyar::webpage.single');
    }

    public function sendResume()
    {

        if ( !\Modules\Partoyar\Models\Partoyar_rel::where('user_id',\Auth::user()->id)->where('partoyar_id',$this->data['id'])->first()) {
            (new Partoyar_rel())->create(['user_id' => \Auth::user()->id , 'partoyar_id'=>$this->data['id']]);
            Toaster::success('درخواست شما با موفقیت ارسال شد.');

        } else {
            Toaster::error(' درخواست شما قبلا ارسال شده است!');
        }
    }
}
