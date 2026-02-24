<?php

namespace Modules\SectionGroup\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\SectionGroup\Models\SectionGroup;

class SectionGroupCreate extends Component
{
    public $form = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('sectiongroup::admin.section-group-create');
    }

    protected function rules()
    {
        return [
            'form.section_group_name' => ['required', 'min:1',],
        ];
    }

    protected $validationAttributes = [
        'form.section_group_name' => 'عنوان  بخش ',
    ];

    public function formSubmit()
    {
        $this->validate();

        if (!empty($this->form['section_group_slug'])) {
            $this->form['section_group_slug'] = SlugService::createSlug(SectionGroup::class, 'section_group_slug', strtolower($this->form['section_group_slug']));
        } else {
            $this->form['section_group_slug'] = SlugService::createSlug(SectionGroup::class, 'section_group_slug', strtolower($this->form['section_group_name']));
        }

        if (SectionGroup::create($this->form)) {
            \Toaster::success(' بخش  ایجاد شد.');
            $this->redirectRoute('resources.section_group.list',   true);
            $this->dispatch('initUpdate');
        }
    }
}
