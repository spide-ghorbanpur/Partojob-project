<?php

namespace App\Livewire\Utils;

use Livewire\Component;

class OfflineMode extends Component
{
    public function render()
    {
        return <<<'HTML'
            <div x-data="{ open: true }" class="fixed z-[200] bottom-0 right-0 w-full cursor-pointer font-[600]" dir="rtl">
                <div wire:offline x-on:click="open = ! open" x-show="open" class="w-full text-center bg-orange-primary/85 backdrop-blur-sm text-white p-3 pb-2.5">دسترسی شما به اینترنت قطع شده است. لطفا اینترنت خود را بررسی نمایید.</div>
            </div>
        HTML;
    }
}
