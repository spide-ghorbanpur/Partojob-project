<?php

namespace Modules\JobHistory\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class UpdateModal extends Component
{
    public $modalID = '';
    public $data = [];
    public $form = [];

    public function mount()
    {
        $this->form['id'] = $this->data->id;
        $this->form['job_title'] = $this->data->job_title;
        $this->form['company_name'] = $this->data->company_name;
        $this->form['from_year'] = $this->data->from_year;
        $this->form['from_month'] = $this->data->from_month;
        $this->form['to_year'] = $this->data->to_year;
        $this->form['to_month'] = $this->data->to_month;
        $this->form['on_working'] = isset($this->data->on_working) && (int)$this->data->on_working;
    }

    public function render()
    {
        return view('jobhistory::update-modal');
    }

    public function onChangeOnWorking()
    {
        $this->dispatch('initSomething');
    }

    protected function rules()
    {
        return [
            'form.job_title' => ['required'],
            'form.company_name' => ['required'],
            'form.from_year' => [
                'required',
                'numeric',
                'min:1300',
                'max:' . \Morilog\Jalali\Jalalian::now()->format('Y'),
            ],
            'form.from_month' => [
                'required',
                'numeric',
                'min:1',
                'max:12',
            ],
            'form.to_year' => [
                'required_unless:form.on_working,true',
                'nullable',
                'numeric',
                'min:1300',
                'max:' . date('Y'),
                function ($attribute, $value, $fail) {
                    $onWorking = $this->form['on_working'];
                    if ($onWorking) {
                        return;
                    }

                    $fromYear = isset($this->form['from_year']) ? $this->form['from_year'] : null;
                    $fromMonth = isset($this->form['from_month']) ? $this->form['from_month'] : null;
                    $toYear = $value;
                    $toMonth = isset($this->form['to_month']) ? $this->form['to_month'] : null;

                    if (
                        !is_numeric($fromYear) || !is_numeric($fromMonth) ||
                        !is_numeric($toYear) || !is_numeric($toMonth)
                    ) {
                        return;
                    }

                    try {
                        $fromDate = Carbon::createFromDate($fromYear, $fromMonth, 2);
                        $toDate = Carbon::createFromDate($toYear, $toMonth, 1);
                    } catch (\Exception $e) {
                        return;
                    }

                    if ($toDate->lt($fromDate)) {
                        $fail('تاربخ پایان همکاری از تاریخ شروع آن نمی تواند کمتر باشد');
                    }
                },
            ],
            'form.to_month' => [
                'required_unless:form.on_working,true',
                'nullable',
                'numeric',
                'min:1',
                'max:12',
            ],
            'form.on_working' => ['nullable', 'boolean'],
        ];
    }

    protected $messages = [
        'form.to_year.required_unless' => 'سال پایان همکاری الزامی است',
        'form.to_month.required_unless' => 'ماه پایان همکاری الزامی است',
    ];
    protected $validationAttributes = [
        'form.job_title' => 'عنوان شغلی',
        'form.company_name' => 'نام مرکز',
        'form.from_year' => 'سال شروع همکاری',
        'form.from_month' => 'ماه شروع همکاری',
        'form.to_year' => 'سال پایان همکاری',
        'form.to_month' => 'ماه پایان همکاری',
        'form.on_working' => 'مشغول به همکاری',
    ];

    public function formSubmit()
    {
        $this->form['from_month'] = $this->getSelectValue($this->form['from_month'] ?? null);
        $this->form['to_month'] = $this->getSelectValue($this->form['to_month'] ?? null);

        $this->validate();

        try {
            $data = [
                'resume_id' => $this->data->resume_id,
                'job_title' => $this->form['job_title'],
                'company_name' => $this->form['company_name'],
                'from_year' => $this->form['from_year'],
                'from_month' => $this->form['from_month'],
                'to_year' => $this->form['on_working'] ? null : $this->form['to_year'],
                'to_month' => $this->form['on_working'] ? null : $this->form['to_month'],
                'on_working' => $this->form['on_working'] ?? false,
            ];

            \Modules\JobHistory\Models\JobHistory::find($this->data->id)->update($data);

            Toaster::success('سابقه شغلی بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('jobHistoryUpdated');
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
            $jobHistory = \Modules\JobHistory\Models\JobHistory::find($this->data->id);
            $jobHistory->delete();
            Toaster::success('سابقه شغلی حذف شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('jobHistoryUpdated');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
