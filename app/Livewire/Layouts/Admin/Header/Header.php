<?php

namespace App\Livewire\Layouts\Admin\Header;

use App\Models\User;
use Livewire\Component;

class Header extends Component
{
    public $UserData;

    public function mount()
    {
        $this->UserData = User::find(auth()->user()->id, ['id', 'first_name', 'last_name', 'email']);
    }

    public function render()
    {

        return view('layouts.admin.header.header');
    }
}
