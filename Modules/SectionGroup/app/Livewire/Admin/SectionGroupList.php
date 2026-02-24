<?php

namespace Modules\SectionGroup\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Modules\SectionGroup\Models\SectionGroup;

class SectionGroupList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $action;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $SectionGroup = SectionGroup::paginate(20);
        if (count($SectionGroup)) {
            $SectionGroup->transform(function ($SectionGroup) {
                return [
                    'id' => $SectionGroup->id,
                    'title' => $SectionGroup->section_group_name,
                    'slug' => $SectionGroup->section_group_slug,
                ];
            });
        }

        return view('sectiongroup::admin.section-group-list', [
            'SectionGroup' => $SectionGroup,
        ]);
    }

    public function actionSubmit()
    {
        try {
            $this->dispatch('initUpdate');
            if (isset($this->action) && $this->action['value'] === 'delete' && count($this->items) > 0 && count($this->items)) {
                $numItems = count($this->items);
                $i = 0;

                foreach ($this->items as $key => $item) {
                    SectionGroup::find($key)->delete();

                    if (++$i === $numItems) {
                        \Toaster::success('موارد انتخاب شده حذف شد!');
                    }
                }
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا در پردازش اطلاعات!');
        }
        return redirect()->to(url()->previous());
    }
}
