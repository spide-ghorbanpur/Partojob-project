<?php

namespace Modules\MyAccount\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class Alarm extends Component
{



    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('myaccount::alarms');
    }

}
