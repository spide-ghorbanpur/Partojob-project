<?php

namespace App\Livewire\Utils;

use Livewire\Component;

class Modal extends Component
{
    public $isOpen = false;
    public $modalId;
    public $content;

    protected $listeners = ['openModal' => 'openModal'];

    public function mount($modalId, $content = null)
    {
        $this->modalId = $modalId;
        $this->content = $content;
    }

    public function openModal($targetModalId)
    {
        // فقط اگر شناسه مودال با شناسه هدف مطابقت داشت، باز شود
        if ($this->modalId === $targetModalId) {
            $this->isOpen = true;
        }
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function render()
    {
        return view('livewire.utils.modal');
    }
}
