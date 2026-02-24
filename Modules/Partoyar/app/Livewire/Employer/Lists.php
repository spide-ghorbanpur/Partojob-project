<?php

namespace Modules\Partoyar\Livewire\Employer; // اصلاح شد

use Livewire\Attributes\Layout;
use Livewire\Component;

use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\Users\Livewire\Jobseeker;

class Lists extends Component
{
    #[Layout('layouts.panel.master')]
    public function render()
    {
        $list = Partoyarjs::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        return view('partoyar::employer.list', [
            'list' => $list
        ]);
    }

    // متد حذف همکاران
    public function deleteTeam($id)
    {
        $item = Partoyarjs::find($id);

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
