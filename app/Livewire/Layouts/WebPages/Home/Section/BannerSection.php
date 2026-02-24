<?php

namespace App\Livewire\Layouts\WebPages\Home\Section;

use Livewire\Component;

class BannerSection extends Component
{
    public $url;
    public $alt;
    public $imageX1;
    public $imageX2;

    public function render()
    {
        return view('livewire.layouts.web-pages.home.section.banner-section');
    }
}
