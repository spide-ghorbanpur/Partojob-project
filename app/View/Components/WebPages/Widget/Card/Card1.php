<?php

namespace App\View\Components\WebPages\Widget\Card;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card1 extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public $id,
        public $url = '',
        public $title = '',
        public $desc = '',
        public $image = [],
        public $watchTime = '',
        public $rate = '',
        public $date = '',
        public $linkName = 'خواندن مطلب',
        public $editorChoice = false,
        public $color = ['#79340D', '#0B3062', '#003B2D','#79340D', '#0B3062', '#003B2D','#79340D', '#0B3062', '#003B2D','#79340D'],
    )
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        if ($this->editorChoice) {
            return view('components.web-pages.widget.card.card2');
        } else {
            return view('components.web-pages.widget.card.card1');
        }
    }
}
