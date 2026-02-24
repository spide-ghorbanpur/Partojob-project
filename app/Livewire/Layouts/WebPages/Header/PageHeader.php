<?php

namespace App\Livewire\Layouts\WebPages\Header;

use App\Models\User;
use Livewire\Component;

class PageHeader extends Component
{
    public $role = 'employer';
    protected $listeners = ['openModal' => 'openModal'];
    public $user = null;

    public function mount()
    {
        if (auth()->check()) {
            $this->user = User::select(['id'])
                ->where('id', auth()->id())
                ->firstOrFail();
            $this->role = isset($this->user) ? $this->user->getRoleNames()[0] : 'employer';
        }

    }

    public function openModal()
    {
        // استفاده از $data
        $this->isOpen = true;
    }

    public function render()
    {
        return view('livewire.layouts.web-pages.header.page-header');
    }
}
