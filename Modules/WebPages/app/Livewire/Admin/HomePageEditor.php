<?php

namespace Modules\WebPages\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

class HomePageEditor extends Component
{
    public $dataList;

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('webpages::admin.home-page-editor');
    }
}
