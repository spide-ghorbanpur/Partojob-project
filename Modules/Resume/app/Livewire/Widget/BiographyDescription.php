<?php

namespace Modules\Resume\Livewire\Widget;

use App\Models\User;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\City\Models\City;
use Modules\Resume\Models\Resume;

class BiographyDescription extends Component
{
    public $form = [];
    protected $listeners = ['profile-updated' => '$refresh'];

    public function mount()
    {
        try {
            $this->User = User::select(['id', 'first_name', 'last_name'])
                ->where('id', auth()->id())
                ->with(['resume' => fn($query) => $query->select(['id', 'user_id', 'biography'])])
                ->firstOrFail();


            $this->form['biography'] = isset($this->User->resume->biography) ? $this->User->resume->biography : '';

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function render()
    {
        return view('resume::widget.biography-description');
    }

    public function formSubmit()
    {
        try {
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
}
