<?php

namespace App\Livewire\Layouts\WebPages\Home\Section;

use Livewire\Component;

class FeaturedItemsSection extends Component
{
    public $data;
    public function mount($data)
    {
        $this->data = $data;
    }

    public function render()
    {
        return view('livewire.layouts.web-pages.home.section.featured-items-section');
    }
}
