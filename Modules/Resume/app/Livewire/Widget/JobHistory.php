<?php

namespace Modules\Resume\Livewire\Widget;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Resume\Models\Resume;
use Morilog\Jalali\Jalalian;

class JobHistory extends Component
{
    public $form = [];
    public $resume_id;
    public $jobHistories = [];
    protected $listeners = ['jobHistoryUpdated' => 'refreshData'];

    public function mount()
    {
        try {
            if (\Auth::user()->resume) {
                $this->resume_id = \Auth::user()->resume->id;
            }else {
                $Resume = Resume::create(['user_id' => \Auth::user()->id]);
                $this->resume_id = $Resume->id;
            }

            $this->form['on_working'] = false;
            $this->getJobHistories(); // گرفتن سوابق شغلی
            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function getJobHistories()
    {
        $this->jobHistories = \Modules\JobHistory\Models\JobHistory::where('resume_id', $this->resume_id)
            ->get()
            ->each(function ($item) {
                $item->setAppends(['duration_label']);
            });
    }

    public function render()
    {
        return view('resume::widget.job-history');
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
        $this->dispatch('initUpdate');
        $this->form['from_month'] = $this->getSelectValue($this->form['from_month'] ?? null);
        $this->form['to_month'] = $this->getSelectValue($this->form['to_month'] ?? null);

        $this->validate();

        try {
            $data = [
                'resume_id' => $this->resume_id,
                'job_title' => $this->form['job_title'],
                'company_name' => $this->form['company_name'],
                'from_year' => $this->form['from_year'],
                'from_month' => $this->form['from_month'],
                'to_year' => $this->form['on_working'] ? null : $this->form['to_year'],
                'to_month' => $this->form['on_working'] ? null : $this->form['to_month'],
                'on_working' => $this->form['on_working'] ?? false,
            ];

            \Modules\JobHistory\Models\JobHistory::create($data);

            $this->form = [];
            $this->form['on_working'] = false;
            Toaster::success('سابقه شغلی افزوده شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('jobHistoryCreated');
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
