<?php

namespace Modules\Resume\Livewire\Widget\Languages;

use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\Resume\Models\Resume;

class Languages extends Component
{
    public $form = [];
    public $resume_id;
    public $Languages = [];
    protected $listeners = ['languagesUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->getLanguages(); // گرفتن سوابق شغلی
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

            $this->getLanguages(); // گرفتن سوابق شغلی
            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function getLanguages()
    {
        $this->Languages = \Modules\Languages\Models\Languages::where('resume_id', $this->resume_id)->get();
    }

    public function render()
    {
        return view('resume::widget.languages.languages');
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
                'resume_id' => $this->resume_id,
                'name' => $this->form['name'],
                'level' => $this->form['level'],
            ];

            \Modules\Languages\Models\Languages::create($data);
            $this->form = [];
            $this->form['level'] = null;
            Toaster::success('زبان افزوده شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('languagesUpdated');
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
