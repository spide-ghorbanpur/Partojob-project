<?php

namespace Modules\FileManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class FileManagerShow extends Component
{
    public $fileInfo = null;

    public function mount($id)
    {
        $File = \Modules\FileManager\Models\FileManager::find($id);
        $FileManagerResource = resolve('FileManagerResource');
        $this->fileInfo = $FileManagerResource->getPath($File)['path'];
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('filemanager::file-manager-show');
    }

    public function copy()
    {
        Toaster::success('آدرس رسانه کپی شد!');
    }
}
