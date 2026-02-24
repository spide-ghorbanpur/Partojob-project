<?php

namespace Modules\Advertisements\Livewire;


use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Advertisements\Models\Advertisements;
use Modules\JobGroup\Models\JobGroup;
use Morilog\Jalali\Jalalian;

class AdvertisementsSearch extends Component
{
    use WithPagination;

    public $selectedJobGroups = [];
    protected $queryString = ['search', 'selectedJobGroups'];

    public $JobGroup = [];

    public function mount()
    {
        $this->JobGroup = JobGroup::select('id', 'job_group_name', 'job_group_slug')->get();
    }



    #[Layout('layouts.web-pages.master')]
    public function render(Request $request)
    {

        $Advertisements = Advertisements::query();
        if(!empty($request->title))
        {
            $Advertisements = $Advertisements->where('title', 'like', '%' . $request->title . '%');
        }
        if(!empty($request->job_group_id))
        {
            $Advertisements = $Advertisements->where('job_group_id',$request->job_group_id  );
        }
        if(!empty($request->city_id))
        {
            $Advertisements = $Advertisements->where('city_id',$request->city_id  );
        }

        $Advertisements =   $Advertisements->where('status', 'published')
            ->with(['company', 'city', 'contract', 'salary'])
            ->orderBy('created_at', 'DESC')->paginate(60)->through(function ($ad) {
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

        return view('advertisements::advertisementsSearch', [
            'Advertisements' => $Advertisements
        ]);
    }
}
