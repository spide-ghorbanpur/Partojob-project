<?php

namespace App\View\Components\Admin\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use phpDocumentor\Reflection\Types\Boolean;

class TextField extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name = '',
        public string $live = '',
        public string $title = '',
        public string $placeholder = '',
        public bool   $nullable = false,
        public bool   $number = false,
        public string $type = 'text',
        public string $class = '',
        public bool   $ignore = false,
        public bool   $focus = false,
        public        $dir = 'rtl',
        public        $value = '',
        public string $desc = '',
        public        $maxLength = false,
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.text-field');
    }
}
