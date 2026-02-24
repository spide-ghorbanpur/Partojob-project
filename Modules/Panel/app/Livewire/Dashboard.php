<?php

namespace Modules\Panel\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('panel::dashboard');
    }
}
