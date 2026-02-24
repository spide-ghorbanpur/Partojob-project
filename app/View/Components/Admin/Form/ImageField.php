<?php

namespace App\View\Components\Admin\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use phpDocumentor\Reflection\Types\Boolean;

class ImageField extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public        $thumbnail = null,
        public        $currentImage = null,
        public string $name = '',
        public string $id = '',
        public string $btnTitle = '',
        public string $class = '',
        public bool   $ignore = false,
        public string $title = '',
        public string $desc = '',
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.image-field');
    }
}
