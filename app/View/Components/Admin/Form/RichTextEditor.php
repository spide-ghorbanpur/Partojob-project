<?php

namespace App\View\Components\Admin\Form;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class RichTextEditor extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $name,
        public string $id,
        public $ignore = false,
        public string $isRepeater = '',
        public string $class = '',
        public string $title = '',
        public string $placeholder = '',
        public string $content = '',
        public string $height = '',
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.form.rich-text-editor');
    }
}
