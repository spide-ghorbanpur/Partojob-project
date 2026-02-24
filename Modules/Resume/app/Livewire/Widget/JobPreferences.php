<?php

namespace Modules\Resume\Livewire\Widget;

use App\Models\User;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\JobGroup\Models\JobGroup;
use Modules\Resume\Models\Resume;
use Modules\Salary\Models\Salary;

class JobPreferences extends Component
{
    public $form = [];
    public $jobGrouparr = [];
    public $User;
    public $data;
    public $salary;
    public $jobGroup;
    protected $listeners = ['dataUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->getData();
        $this->skipRender();
        $this->render();
    }

    public function mount()
    {
        try {
            $this->getData();

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function getData()
    {
        $this->User = auth()->user()->resume;
        $this->salary = Salary::get()->all();
        $this->jobGroup = JobGroup::get()->all();

        $this->form['current_job_group'] = null;

        if (isset(auth()->user()->resume->job_group_tbl) && count(auth()->user()->resume->job_group_tbl) && auth()->user()->resume->job_group_tbl->first()->job_group_name) {
            $this->form['current_job_group'] = auth()->user()->resume->job_group_tbl->first()->job_group_name;
        }
        $this->jobGrouparr = auth()->user()->resume->job_group_tbl->pluck('id');

        $this->form['job_group'] = auth()->user()->resume->job_group_tbl->pluck('id');
        $this->form['salaryprice'] =auth()->user()->resume->salaryprice;
       // $this->data['salary'] = isset($this->User->salary_id) ? Salary::find($this->User->salary_id)->title : '';
        $this->data['salaryprice'] = auth()->user()->resume->salaryprice;
       // $this->form['salary_id'] = $this->User->salary_id;
    }


    public function render()
    {
        return view('resume::widget.job-preferences');
    }

    public function formSubmit()
    {
        try {


            $resume = Resume::updateOrCreate(
                ['user_id' => auth()->id()],
                $this->form
            );

            $resume->job_group_tbl()->sync($this->jobGrouparr);

            Toaster::success('تغییرات بروزرسانی شد!');
          //  $this->dispatch('close-modal');
           // $this->dispatch('initUpdate')->self();
            //$this->dispatch('dataUpdated');
            return $this->redirect(route('panel.resume.builder'));
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی پروفایل: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : null;
    }
}
