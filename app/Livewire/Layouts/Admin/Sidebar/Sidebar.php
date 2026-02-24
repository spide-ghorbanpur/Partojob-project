<?php

namespace App\Livewire\Layouts\Admin\Sidebar;

use Livewire\Component;
use Modules\Article\Models\ArticleComments;

class Sidebar extends Component
{
    public $commentsCount = 0;

    public function mount()
    {
        $this->commentsCount = ArticleComments::where('status', 'pending')->get()->count();
    }


    public function render()
    {
        return view('layouts.admin.sidebar.sidebar');
    }
}
