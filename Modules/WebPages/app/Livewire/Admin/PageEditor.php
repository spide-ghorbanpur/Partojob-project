<?php

namespace Modules\WebPages\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

class PageEditor extends Component
{
    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('webpages::admin.page-editor');
    }
}
