<?php

namespace Modules\JobGroup\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\JobGroup\Models\JobGroup;

class JobGroupEdit extends Component
{
    public $form = [];
    public $data;

    public function mount($id)
    {
        try {
            $this->dispatch('initSomething');
            $this->data = JobGroup::find($id);

            if (empty($this->data)) {
                Toaster::error('گروه شغلی یافت نشد!');
                $this->redirectRoute('resources.job_group.list');
            } else {
                $this->dispatch('initSomething');

                $this->form['id'] = $id;
                $this->form = $this->data->toArray();
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا در پردازش اطلاعات!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('jobgroup::admin.job-group-edit');
    }

    protected function rules()
    {
        return [
            'form.job_group_name' => ['required', 'min:1',],
        ];
    }

    protected $validationAttributes = [
        'form.job_group_name' => 'عنوان گروه شغلی',
    ];

    public function formSubmit()
    {
        $this->validate();

        try {
            if (empty($this->form['job_group_slug'])) {
                $this->form['job_group_slug'] = SlugService::createSlug(JobGroup::class, 'job_group_slug', strtolower($this->form['job_group_name']));
            } else {
                if ($this->data['job_group_slug'] != $this->form['job_group_slug']) {
                    $this->form['job_group_slug'] = SlugService::createSlug(JobGroup::class, 'job_group_slug', strtolower($this->form['job_group_slug']));
                }
            }

            if (JobGroup::find($this->data->id)->update($this->form)) {
                \Toaster::success('گروه شغلی بروزرسانی شد.');
                $this->dispatch('initUpdate');
            }
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
