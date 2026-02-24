<?php

namespace Modules\Resume\Livewire\Widget\Educations;

use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Education\Models\Education;
use Modules\Resume\Models\Resume;
use Modules\Resume\Models\ResumeEducation;

class EducationHistory extends Component
{
    public $form = [];
    public $resume_id;
    public $data = [];
    public $EducationLevel;
    protected $listeners = ['dataUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->getData(); // گرفتن سوابق شغلی
        $this->skipRender();
        $this->render();
    }

    public function mount()
    {
        try {
            if (\Auth::user()->resume) {
                $this->resume_id = \Auth::user()->resume->id;
            } else {
                $Resume = Resume::create(['user_id' => \Auth::user()->id]);
                $this->resume_id = $Resume->id;
            }

            $this->EducationLevel = Education::get()->all();

            $this->form['on_training'] = false;
            $this->getData(); // گرفتن سوابق شغلی
            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function getData()
    {
        $this->data = ResumeEducation::where('resume_id', $this->resume_id)
            ->get()
            ->each(function ($item) {
                $item->setAppends(['duration_label']);
            });
    }

    public function render()
    {
        return view('resume::widget.educations.education-history');
    }

    public function onChangeOnWorking()
    {
        $this->dispatch('initSomething');
    }

    protected function rules()
    {
        return [
            'form.education_id' => ['required'],
            'form.field_if_study' => ['required'],
            'form.to_date' => [
                'required_unless:form.on_training,true',
                'nullable',
                'numeric',
                'digits:4',
            ],
        ];
    }

    protected $messages = [
        'form.to_date.required_unless' => 'سال اخذ مدرک الزامی است',
    ];

    protected $validationAttributes = [
        'form.education_id' => 'مقطع تحصیلی',
        'form.field_if_study' => 'رشته تحصیلی',
        'form.to_date' => 'سال اخذ مدرک',
    ];

    public function formSubmit()
    {
        $this->dispatch('initUpdate');
        $this->form['education_id'] = $this->getSelectValue($this->form['education_id'] ?? null);

        $this->validate();

        try {
            $data = [
                'resume_id' => $this->resume_id,
                'education_id' => $this->form['education_id'],
                'field_if_study' => $this->form['field_if_study'],
                'university_name' => $this->form['university_name'],
                'to_date' => !$this->form['on_training'] ? $this->form['to_date'] : null,
            ];

            ResumeEducation::create($data);
            $this->form = [];
            $this->form['on_training'] = false;
            Toaster::success('سابقه تحصیلی افزوده شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('dataUpdated');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی پروفایل: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($month)
    {
        return is_array($month) ? $month['value'] : $month;
    }
}
