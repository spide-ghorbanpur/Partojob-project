<?php

namespace Modules\Resume\Livewire\Widget;

use App\Models\User;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\City\Models\City;
use Modules\Resume\Models\Resume;

class BasicInfo extends Component
{
    public $form = [];
    public $sex= '';
    public $Cities;
    protected $listeners = ['profile-updated' => '$refresh'];

    public function mount()
    {
        try {
            $this->User = User::select(['id', 'first_name', 'last_name'])
                ->where('id', auth()->id())
                ->with(['resume' => fn($query) => $query->select(['id', 'user_id', 'gender', 'marital_status', 'military_status', 'city_id', 'neighborhood', 'birth_year','plan'])])
                ->firstOrFail();


            $this->Cities = City::get();

            $this->fullName = $this->User->first_name . ' ' . $this->User->last_name;

            $this->form['gender'] = isset($this->User->resume->gender) ? $this->User->resume->gender : null;
            $this->form['marital_status'] = isset($this->User->resume->marital_status) ? $this->User->resume->marital_status : null;
            $this->form['military_status'] = isset($this->User->resume->military_status) ? $this->User->resume->military_status : null;
            $this->form['city_id'] = isset($this->User->resume->city_id) ? $this->User->resume->city_id : null;
            $this->form['city_name'] = isset($this->User->resume->city_id) ? $this->User->resume->city_tbl->name : null;
            $this->form['neighborhood'] = isset($this->User->resume->neighborhood) ? $this->User->resume->neighborhood : null;
            $this->form['birth_year'] = isset($this->User->resume->birth_year) ? $this->User->resume->birth_year : null;
            $this->form['plan'] = isset($this->User->resume->plan) ? $this->User->resume->plan : null;

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function render()
    {
        return view('resume::widget.basic-info');
    }

    public function formSubmit()
    {
        try {
            if (is_array($this->form['gender']) && $this->form['gender']) {
                $this->form['gender'] = $this->getSelectValue($this->form['gender'] ?? null);
            }
            if (is_array($this->form['marital_status']) && $this->form['marital_status']) {
                $this->form['marital_status'] = $this->getSelectValue($this->form['marital_status'] ?? null);
            }
            if (is_array($this->form['military_status']) && $this->form['military_status']) {
                $this->form['military_status'] = $this->getSelectValue($this->form['military_status'] ?? null);
            }
            if (is_array($this->form['city_id']) && $this->form['city_id']) {
                $this->form['city_id'] = $this->getSelectValue($this->form['city_id'] ?? null);
            }
            if (is_array($this->form['birth_year']) && $this->form['birth_year']) {
                $this->form['birth_year'] = $this->form['birth_year'] ?: null;
            }
            if (is_array($this->form['plan']) && $this->form['plan']) {
                $this->form['plan'] = $this->getSelectValue($this->form['plan'] ?? null);
            }

            Resume::updateOrCreate(
                ['user_id' => auth()->id()],
                $this->form
            );

            Toaster::success('تغییرات بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate')->self();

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
