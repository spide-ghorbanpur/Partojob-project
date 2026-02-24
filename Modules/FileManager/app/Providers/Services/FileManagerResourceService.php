<?php

namespace Modules\FileManager\app\Providers\Services;

class FileManagerResourceService
{
    public function getPath($file, $size = '/full/')
    {
        if ($file) {
            $path['path'] = $file->used . ($file->file_type == 'image' ? $size : '/') . $file->file_name;
            if ($file->sizes && $file->file_type == 'image') {
                foreach (json_decode($file->sizes, true) as $key => $item) {
                    $path['sizes'][$key] = $file->used . '/' . $item . '/' . $file->file_name;
                }
                $path['preview'] = $file->used . '/300/' . $file->file_name;
                $path['full'] = $file->used . '/full/' . $file->file_name;
            } else {
                $path['path'] = $file->used . '/' . $file->file_name;
            }

            return $path;
        } else {
            return $path = ['path' => asset('assets/images/no-image.png')];
        }
    }

    public function getImage($file, $size, $defaultImage = '')
    {
        $size1x = null;
        $size2x = null;

        if ($file && $file->file_type == 'image') {
            if ($file->sizes && isset(json_decode($file->sizes, true)[$size])) {
                $size1x = $file->used . '/' . json_decode($file->sizes, true)[$size] . '/' . $file->file_name;
                $size2x = $file->used . '/' . json_decode($file->sizes, true)[$size . '@2x'] . '/' . $file->file_name;
            } else {
                $size1x = $file->used . '/full/' . $file->file_name;
            }
        } else {
            $size1x = $defaultImage;
        }

        return [
            'x1' => $size1x,
            'x2' => $size2x
        ];
    }
}
