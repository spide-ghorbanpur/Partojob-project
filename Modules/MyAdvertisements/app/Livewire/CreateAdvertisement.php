<?php

namespace Modules\MyAdvertisements\Livewire;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;
use Modules\City\Models\City;
use Modules\ContractType\Models\ContractType;
use Modules\Education\Models\Education;
use Modules\JobGroup\Models\JobGroup;
use Modules\Military\Models\Military;
use Modules\Salary\Models\Salary;
use Modules\WorkExperience\Models\WorkExperience;

class CreateAdvertisement extends Component
{
    public $form = [];
    public $JobGroup = [];
    public $ContractType = [];
  //  public $Salary = [];
  //  public $Education = [];
    public $WorkExperience = [];
    public $Military = [];
     public $Cities;

    public function mount()
    {
        try {
            $this->JobGroup = JobGroup::get()->toArray();
            $this->ContractType = ContractType::get()->toArray();
          //  $this->Salary = Salary::get()->toArray();
          //  $this->Education = Education::get()->toArray();
            $this->Cities = City::get();
            $this->WorkExperience = WorkExperience::get();
            $this->Military = Military::get();

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا!');
        }
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('myadvertisements::create-advertisement');
    }

    protected function rules()
    {
        return [
            'form.title' => ['required'],
            'form.job_group_id' => ['required'],
            'form.contract_type_id' => ['required'],
            'form.salaryprice' => ['required'],
            'form.percase' => ['required'],
            'form.description' => ['required'],
            'form.city_id' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.title' => 'عنوان آگهی شغلی',
        'form.job_group_id' => 'گروه شغلی',
        'form.contract_type_id' => 'نوع همکاری',
        'form.salaryprice' => 'حداقل حقوق',
        'form.percase' => 'پرکیس',
        'form.description' => 'شرح شغل',
        'form.city_id' => '  موقعیت مکانی',
    ];


    public function formSubmit()
    {
        $this->form['job_group_id'] = $this->getSelectValue($this->form['job_group_id'] ?? null);
        $this->form['contract_type_id'] = $this->getSelectValue($this->form['contract_type_id'] ?? null);
        $this->form['percase'] = $this->getSelectValue($this->form['percase'] ?? null);
        $this->form['plan'] = $this->getSelectValue($this->form['plan'] ?? null);
       $this->form['city_id'] = $this->getSelectValue($this->form['city_id'] ?? null);
       // $this->form['salary_id'] = $this->getSelectValue($this->form['salary_id'] ?? null);

        $this->validate();

        try {
            $Resource = resolve('AdvertisementsResource');
            if ($Resource->create($this->form)) {
                $this->dispatch('initUpdate')->self();
                $this->redirectRoute('panel.my-advertisements.list');
            }
            Toaster::success('أگهی شغلی ثبت شد.');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error($e->getMessage());
        }
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
