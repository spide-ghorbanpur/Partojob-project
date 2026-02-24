<?php

namespace Modules\Utils\Livewire;

use Livewire\Component;
use Modules\Article\Models\Category;

class OffCanvas extends Component
{
    public function render()
    {
        return view('utils::off-canvas');
    }
}
