<?php

namespace App\View\Components\Admin\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use phpDocumentor\Reflection\Types\Boolean;

class SwitchField extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $id = '',
        public string $name = '',
        public string $title = '',
        public string $placeholder = '',
        public bool   $nullable = false,
        public string $type = 'checkbox',
        public string $class = '',
        public bool   $ignore = false,
        public string $desc = '',
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.switch-field');
    }
}
