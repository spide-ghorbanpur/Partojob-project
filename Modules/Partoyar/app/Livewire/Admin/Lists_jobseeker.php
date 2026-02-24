<?php

namespace Modules\Partoyar\Livewire\Admin; // اصلاح شد

use Illuminate\Http\Client\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;

use Modules\Partoyar\Models\Partoyarem;
use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\Users\Livewire\Jobseeker;
use function Illuminate\Support\query;

class Lists_jobseeker extends Component
{
    #[Layout('layouts.admin.master')]
    public function render( )
    {
        $list = Partoyarem::query();
        foreach (\Modules\Partoyar\Models\Partoyarem::weeksday() as $key => $item)
        {
            if(\request()->input(''.$key.''))
            {
                $list = $list->where($key,1);

            }
        }

        $list = $list->orderBy('created_at', 'DESC')
            ->paginate(20);
        return view('partoyar::admin.jobseeker.list', [
            'list' => $list
        ]);
    }

    // متد حذف همکاران
    public function deleteTeam($id)
    {
        $item = Partoyarem::find($id);

        if (!$item) {
            session()->flash('error', 'آیتم مورد نظر پیدا نشد.');
            return;
        }

        $item->delete();

        session()->flash('message', 'آیتم با موفقیت حذف شد.');

        // بروزرسانی جدول
      //  $this->emit('teamDeleted');
    }
}
