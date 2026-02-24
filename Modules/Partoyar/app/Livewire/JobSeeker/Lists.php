<?php

namespace Modules\Partoyar\Livewire\JobSeeker; // اصلاح شد

use Livewire\Attributes\Layout;
use Livewire\Component;

use Modules\Partoyar\Models\Partoyarem;
use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\Users\Livewire\Jobseeker;

class Lists extends Component
{
    #[Layout('layouts.panel.master')]
    public $form = [];
    public function render()
    {
        $list = Partoyarem::where('user_id', auth()->user()->id)
            ->orderBy('created_at', 'DESC')
            ->paginate(20);

        return view('partoyar::jobseeker.list', [
            'list' => $list
        ]);
    }
    public function partoyarRuleChanged()
    {
        if ($this->form['partoyar_rule']==1) {
            auth()->user()->update(['partoyar_rule'=>1]);
            return redirect(request()->header('Referer'));
        }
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
