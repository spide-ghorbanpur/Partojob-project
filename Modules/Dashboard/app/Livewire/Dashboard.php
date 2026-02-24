<?php

namespace Modules\Dashboard\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('dashboard::dashboard');
    }
}
