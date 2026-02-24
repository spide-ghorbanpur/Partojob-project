<?php

namespace Modules\Resume\Livewire\Widget;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\FileManager\Http\Controllers\FileManagerController;
use Modules\Resume\Models\Resume;

class AboutMe extends Component
{
    use WithFileUploads;

    public $form = [];
    public $User;
    public $avatar = null;

    public function mount()
    {
        try {
            $this->User = User::select(['id', 'first_name', 'last_name'])
                ->where('id', auth()->id())
                ->with(['resume' => fn($query) => $query->select(['id', 'user_id', 'job_title', 'job_status', 'avatar'])])
                ->firstOrFail();

            $this->form['first_name'] = $this->User->first_name;
            $this->form['last_name'] = $this->User->last_name;
            $this->form['job_title'] = optional($this->User->resume)->job_title ?? '';
            $this->form['job_status'] = optional($this->User->resume)->job_status ?? '';

            $FileManagerResource = resolve('FileManagerResource');
            $this->dispatch('initSomething');

            $this->form['current_avatar'] = isset($this->User->resume->avatar_tbl) ? $FileManagerResource->getPath($this->User->resume->avatar_tbl) ?: $FileManagerResource->getPath($this->User->resume->avatar_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }

    public function render()
    {
        return view('resume::widget.about-me');
    }

    protected function rules()
    {
        return [
            'form.first_name' => ['required', 'min:1',],
            'form.last_name' => ['required', 'min:1',],
        ];
    }

    protected $validationAttributes = [
        'form.first_name' => 'نام',
        'form.last_name' => 'نام خانوادگی',
    ];

    public function formSubmit()
    {
        $this->validate();

        try {
            auth()->user()->update([
                'first_name' => $this->form['first_name'],
                'last_name' => $this->form['last_name']
            ]);

            $this->form['job_status'] = isset($this->form['job_status']) && is_array($this->form['job_status']) ? $this->form['job_status']['value'] : $this->form['job_status'];

            Resume::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'job_title' => $this->form['job_title'],
                    'job_status' => $this->form['job_status'],
                ]
            );

            Toaster::success('تغییرات بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate')->self();
            $this->dispatch('profile-updated', [
                'full_name' => auth()->user()->first_name . ' ' . auth()->user()->last_name,
            ]);

        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی پروفایل: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }


    public function formAvatarSubmit()
    {
        $this->validate();

        try {
            $user = auth()->user();
            $resume = $user->resume()->firstOrNew([]);

            if ($this->avatar) {
                $this->form['avatar'] = FileManagerController::FileUploader(
                    $this->avatar,
                    'user/avatar',
                    [
                        [45, 45, 'fit', 'small'],
                        [90, 90, 'fit', 'small@2x'],
                        [54, 54, 'fit', 'side_avatar'],
                        [108, 108, 'fit', 'side_avatar@2x'],
                        [90, 90, 'fit', 'profile'],
                        [180, 180, 'fit', 'profile@2x']
                    ]
                );
            }

            $resume->fill(['avatar' => $this->form['avatar'] ?? null])->save();
            $user->refresh();

            Toaster::success('تصویر پروفایل با موفقیت بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate')->self();
            $FileManagerResource = resolve('FileManagerResource');
            $this->dispatch('initSomething');
            $this->form['current_avatar'] = $this->User->resume->avatar_tbl ? $FileManagerResource->getPath($this->User->resume->avatar_tbl) ?: $FileManagerResource->getPath($this->User->resume->avatar_tbl)['path'] : '';
            $avatarPath = $resume->avatar
                ? $FileManagerResource->getPath($this->User->resume->avatar_tbl)
                : asset('assets/images/panel/avatar-sample.svg');
            $this->dispatch('avatar-updated', avatar: $avatarPath);

        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی پروفایل: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
