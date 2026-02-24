<?php

namespace App\View\Components\Admin\Form\Repeater;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class TextRepeaterField extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name,
        public string $id,
        public string $title = '',
        public string $placeholder = '',
        public string $addButtonLabel = '',
        public string $class = '',
        public array  $hasCurrentData = [],
    )
    {
        //
    }

    public function customFunction(): string
    {
//        dd("string from a custom function component");
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.repeater.text-repeater-field');
    }
}
