<?php

namespace Modules\FileManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\FileManager\Http\Controllers\FileManagerController;

class FileManagerUploader extends Component
{
    use WithFileUploads;
    public $thumbnail = null;
    public $fileInfo = null;

    public function formSubmit()
    {
        if ($File = FileManagerController::FileUploader($this->thumbnail, 'file-uploader')) {
            $File = \Modules\FileManager\Models\FileManager::find($File);
            $FileManagerResource = resolve('FileManagerResource');
            $this->fileInfo = $FileManagerResource->getPath($File)['path'];
            Toaster::success('فایل با موفقیت آپلود شد!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('filemanager::file-manager-uploader');
    }

    public function copy()
    {
        Toaster::success('آدرس رسانه کپی شد!');
    }
}
