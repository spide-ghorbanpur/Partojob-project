<?php

namespace Modules\Resume\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ResumeBuilder extends Component
{
    public function mount()
    {
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('resume::resume-builder');
    }
}
