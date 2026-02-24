<?php

namespace Modules\SectionGroup\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\SectionGroup\Models\SectionGroup;

class SectionGroupEdit extends Component
{
    public $form = [];
    public $data;

    public function mount($id)
    {
        try {
            $this->dispatch('initSomething');
            $this->data = SectionGroup::find($id);

            if (empty($this->data)) {
                Toaster::error(' بخش  یافت نشد!');
                $this->redirectRoute('resources.section_group.list');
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
        return view('sectiongroup::admin.section-group-edit');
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

        try {
            if (empty($this->form['section_group_slug'])) {
                $this->form['section_group_slug'] = SlugService::createSlug(SectionGroup::class, 'section_group_slug', strtolower($this->form['section_group_name']));
            } else {
                if ($this->data['section_group_slug'] != $this->form['section_group_slug']) {
                    $this->form['section_group_slug'] = SlugService::createSlug(SectionGroup::class, 'section_group_slug', strtolower($this->form['section_group_slug']));
                }
            }

            if (SectionGroup::find($this->data->id)->update($this->form)) {
                \Toaster::success(' بخش  بروزرسانی شد.');
                $this->dispatch('initUpdate');
            }
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
