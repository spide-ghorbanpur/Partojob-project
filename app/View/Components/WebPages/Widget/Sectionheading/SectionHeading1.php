<?php

namespace App\View\Components\WebPages\Widget\Sectionheading;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SectionHeading1 extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public $title = '',
        public $linkName = 'مشاهده همه',
        public $url = '',
        public $class = '',
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.web-pages.widget.sectionheading.section-heading1');
    }
}
