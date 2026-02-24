<?php

namespace Modules\JobGroup\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Modules\JobGroup\Models\JobGroup;

class JobGroupList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $action;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $JobGroup = JobGroup::paginate(20);
        if (count($JobGroup)) {
            $JobGroup->transform(function ($JobGroup) {
                return [
                    'id' => $JobGroup->id,
                    'title' => $JobGroup->job_group_name,
                    'slug' => $JobGroup->job_group_slug,
                ];
            });
        }

        return view('jobgroup::admin.job-group-list', [
            'JobGroup' => $JobGroup,
        ]);
    }

    public function actionSubmit()
    {
        try {
            $this->dispatch('initUpdate');
            if (  count($this->items) > 0 && count($this->items)) {
                $numItems = count($this->items);
                $i = 0;

                foreach ($this->items as $key => $item) {
                    JobGroup::find($key)->delete();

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
