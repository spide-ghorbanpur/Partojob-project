<?php

namespace Modules\Advertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\JobGroup\Models\JobGroup;
use Morilog\Jalali\Jalalian;

class Advertisements extends Component
{
    use WithPagination;

    public $selectedJobGroups = [];
    protected $queryString = ['search', 'selectedJobGroups'];

    public $JobGroup = [];

    public function mount()
    {
        $this->JobGroup = JobGroup::select('id', 'job_group_name', 'job_group_slug')->get();
    }

    public function removeFilter($jobGroupId)
    {
        $this->selectedJobGroups = array_values(array_diff(
            $this->selectedJobGroups,
            [(string)$jobGroupId]
        ));

        $this->dispatch('livewire:update');
    }

    public function clearAllFilters()
    {
        $this->selectedJobGroups = [];
        $this->resetPage();
    }

    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $selected = array_map('intval', $this->selectedJobGroups);

        $Advertisements = \Modules\Advertisements\Models\Advertisements::query()
            ->where('status', 'published')
            ->when(!empty($selected), fn($q) => $q->whereIn('job_group_id', $selected))
            ->with(['company', 'city', 'contract', 'salary'])
            ->orderBy('created_at', 'DESC')
            ->paginate(20)
            ->through(function ($ad) {
                $FileManagerResource = resolve('FileManagerResource');
                return [
                    'id' => $ad->id,
                    'title' => $ad->title,
                    'slug' => $ad->slug,
                    'company_name' => $ad->company->name ?? 'نامشخص',
                    'city_name' => $ad->city->name ?? 'نامشخص',
                    'province_name' => $ad->city->province ?? 'نامشخص',
                    'contract_type_name' => $ad->contract->contract_type_name ?? 'نامشخص',
                    'salary_name' => $ad->salary->title ?? 'نامشخص',
                    'salaryprice' => $ad->salaryprice ?? 'نامشخص',
                    'gender' => $ad->gender,
                    'status' => $ad->status,
                    'avatar' => $FileManagerResource->getImage($ad->company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg'),
                    'created_at' => Jalalian::forge($ad->created_at)->ago(),
                ];
            });

        return view('advertisements::advertisements', [
            'Advertisements' => $Advertisements
        ]);
    }
}
