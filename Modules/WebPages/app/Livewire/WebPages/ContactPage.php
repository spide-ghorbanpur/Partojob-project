<?php

namespace Modules\WebPages\Livewire\WebPages;

use Livewire\Attributes\Layout;
use Livewire\Component;

class ContactPage extends Component
{
    #[Layout('layouts.web-pages.master')]
    public function render()
    {
        return view('webpages::web-pages.contact-page');
    }
}
