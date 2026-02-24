<?php

namespace Modules\Partoyar\Livewire\Webpage; // اصلاح شد

use Livewire\Attributes\Layout;
use Livewire\Component;

use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\Users\Livewire\Jobseeker;

class Lists extends Component
{
    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        $list = Partoyarjs::where('status',1)->orderBy('created_at', 'DESC')
            ->paginate(20);

        return view('partoyar::webpage.list', [
            'lists' => $list
        ]);
    }

}
