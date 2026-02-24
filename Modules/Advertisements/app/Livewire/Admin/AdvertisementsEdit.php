<?php

namespace Modules\Advertisements\Livewire\Admin;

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

class AdvertisementsEdit extends Component
{
    public $data;
    public $form = [];
    public $JobGroup = [];
    public $ContractType = [];
    public $Salary = [];
    public $Education = [];
    public $WorkExperience = [];
    public $Military = [];
    public $Cities;

    public function mount($id)
    {
        $this->data = Advertisements::findOrFail($id);

        try {
            $this->JobGroup = JobGroup::get()->toArray();
            $this->ContractType = ContractType::get()->toArray();
            $this->Salary = Salary::get()->toArray();
            $this->Education = Education::get()->toArray();
            $this->Cities = City::get();
            $this->WorkExperience = WorkExperience::get();
            $this->Military = Military::get();
            $this->form = $this->data->toArray();

            unset($this->form['published_at']);
            unset($this->form['expire_at']);
            unset($this->form['company_id']);
            unset($this->form['user_id']);
            unset($this->form['payments_status']);
            unset($this->form['renew_count']);
            unset($this->form['created_at']);
            unset($this->form['updated_at']);

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('advertisements::admin.advertisements-edit');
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
            'form.status' => ['required'],

        ];
    }

    protected $validationAttributes = [
        'form.title' => 'عنوان آگهی شغلی',
        'form.job_group_id' => 'گروه شغلی',
        'form.contract_type_id' => 'نوع همکاری',
        'form.salaryprice' => 'حداقل حقوق',
        'form.percase' => 'پرکیس',
        'form.description' => 'شرح شغل',
        'form.status' => 'وضعیت',
    ];

    public function formSubmit()
    {
        $this->form['job_group_id'] = $this->getSelectValue($this->form['job_group_id'] ?? null);
        $this->form['contract_type_id'] = $this->getSelectValue($this->form['contract_type_id'] ?? null);
       // $this->form['city_id'] = $this->getSelectValue($this->form['city_id'] ?? null);
     //   $this->form['salary_id'] = $this->getSelectValue($this->form['salary_id'] ?? null);
        $this->form['status'] = $this->getSelectValue($this->form['status'] ?? null);
        $this->form['percase'] = $this->getSelectValue($this->form['percase'] ?? null);
        $this->validate();

        try {
            $Resource = resolve('AdvertisementsResource');
            if ($Resource->update($this->form)) {
                $this->dispatch('initUpdate')->self();
            }
            Toaster::success('أگهی شغلی بروزرسانی شد.');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
