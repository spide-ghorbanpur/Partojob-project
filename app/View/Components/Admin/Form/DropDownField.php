<?php

namespace App\View\Components\Admin\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use phpDocumentor\Reflection\Types\Boolean;

class DropDownField extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name,
        public string $id,
        public bool   $ignore = false,
        public bool   $nullable = false,
        public        $searchable = 'false',
        public string $class = '',
        public string $title = '',
        public string $placeholder = '',
        public string $onChangeAction = '',
        public bool   $multiple = false,
        public array  $items = [],
        public string $maxItemCount = '-1',
    )
    {
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.drop-down-field');
    }
}
