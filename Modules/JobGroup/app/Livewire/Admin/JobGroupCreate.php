<?php

namespace Modules\JobGroup\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\JobGroup\Models\JobGroup;

class JobGroupCreate extends Component
{
    public $form = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('jobgroup::admin.job-group-create');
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

        if (!empty($this->form['job_group_slug'])) {
            $this->form['job_group_slug'] = SlugService::createSlug(JobGroup::class, 'job_group_slug', strtolower($this->form['job_group_slug']));
        } else {
            $this->form['job_group_slug'] = SlugService::createSlug(JobGroup::class, 'job_group_slug', strtolower($this->form['job_group_name']));
        }

        if (JobGroup::create($this->form)) {
            \Toaster::success('گروه شغلی ایجاد شد.');
            $this->redirectRoute('resources.job_group.list', navigate: true);
            $this->dispatch('initUpdate');
        }
    }
}
