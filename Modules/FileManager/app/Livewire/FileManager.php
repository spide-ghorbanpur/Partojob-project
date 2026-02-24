<?php

namespace Modules\FileManager\Livewire;

use Illuminate\Support\Facades\File;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class FileManager extends Component
{
    #[Layout('layouts.admin.master')]
    public function render()
    {
        $FileManagerResource = resolve('FileManagerResource');
        $Files = \Modules\FileManager\Models\FileManager::orderBy('created_at', 'desc')->paginate(10);
        if (count($Files)) {
            $Files->getCollection()->transform(function ($item) use ($FileManagerResource) {
                return [
                    'id' => $item->id,
                    'org_name' => $item->org_name,
                    'file_type' => $item->file_type,
                    'thumbnail' => $FileManagerResource->getPath($item),
                ];
            });
        }

        return view('filemanager::file-manager', [
            'Files' => $Files
        ]);
    }
}
