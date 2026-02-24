<?php

namespace Modules\Resume\Livewire\Widget\Educations;

use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Education\Models\Education;
use Modules\Resume\Models\ResumeEducation;

class EducationUpdateModal extends Component
{
    public $modalID = '';
    public $data = [];
    public $form = [];
    public $EducationLevel;
    protected $listeners = ['dataUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->skipRender();
        $this->render();
    }


    public function mount()
    {
        $this->form['id'] = $this->data->id;
        $this->data->education = Education::find($this->data->education_id)->title;
        $this->form['education_id'] = $this->data->education_id;
        $this->form['field_if_study'] = $this->data->field_if_study;
        $this->form['university_name'] = $this->data->university_name;
        $this->form['to_date'] = $this->data->to_date;

        $this->EducationLevel = Education::get()->all();
        $this->form['on_training'] = $this->data->to_date ? false : true;
    }

    public function render()
    {
        return view('resume::widget.educations.education-update-modal');
    }

    public function onChangeOnWorking()
    {
        $this->dispatch('initSomething');
    }

    protected function rules()
    {
        return [
            'form.name' => ['required', 'min:3',],
            'form.level' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.name' => 'نام',
        'form.level' => 'سطح',
    ];

    public function formSubmit()
    {
        $this->dispatch('initUpdate');
        $this->form['level'] = $this->getSelectValue($this->form['level'] ?? null);
        $this->validate();

        try {
            $data = [
                'name' => $this->form['name'],
                'level' => $this->form['level'],
            ];

            ResumeEducation::find($this->data->id)->update($data);

            Toaster::success('زبان بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('dataUpdated');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($month)
    {
        return is_array($month) ? $month['value'] : $month;
    }

    public function removeHistory()
    {
        try {
            ResumeEducation::find($this->data->id)->delete();
            $this->dispatch('dataUpdated');
            Toaster::success('زبان حذف شد!');
            $this->dispatch('close-modal');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
