<?php

namespace Modules\MyTeams\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\MyTeams\Models\TeamsResume;
use Morilog\Jalali\Jalalian;

class ReceivedResumeShow extends Component
{

    public function render()
    {
        return view('myteams::received-resume-show');
    }
}
