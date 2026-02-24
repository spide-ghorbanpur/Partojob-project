<?php

namespace Modules\MyAdvertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\MyAdvertisements\Models\AdvertisementsResume;
use Morilog\Jalali\Jalalian;

class ReceivedResumeShow extends Component
{

    public function render()
    {
        return view('myadvertisements::received-resume-show');
    }
}
