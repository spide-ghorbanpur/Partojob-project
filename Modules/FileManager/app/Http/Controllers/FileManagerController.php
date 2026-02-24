<?php

namespace Modules\FileManager\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Modules\FileManager\Models\FileManager;
use function Pest\Laravel\json;

class FileManagerController extends Controller
{
    public static function FileUploader($file, $used = 'system', $sizes = null, $disk = 'local')
    {
        $prefix_name = date('Ymdhms');
        $Attachments = new FileManager();
        $Attachments->uid = auth()->user()->id;
        $Attachments->disk = $disk;
        $Attachments->org_name = $file->getClientOriginalName();
        $Attachments->file_name = $prefix_name . '-' . $file->getClientOriginalName();
        $Attachments->extension = $file->getClientOriginalExtension();
        $Attachments->file_type = Str::contains($file->getMimeType(), 'image') ? 'image' : 'file';
        $Attachments->used = 'disk/' . $used;
        $Attachments->sizes = null;
        $Attachments->file_size = round($file->getSize() / 1000);

        // مسیر پایه برای public_html
        $whitelist = array('127.0.0.1','::1','localhost');

        $publicHtmlPath = in_array($_SERVER['REMOTE_ADDR'], $whitelist) ? public_path() : base_path('..');

        if ($Attachments->file_type == 'image') {
            // ساخت پوشه full
            $fullPath = $publicHtmlPath . '/disk/' . $used . '/full';
            if (!File::exists($fullPath)) {
                File::makeDirectory($fullPath, 0755, true, true);
            }
            // ذخیره فایل تو مسیر full
            $path = $file->storeAs($used . '/full', $Attachments->file_name, 'public');

            if ($sizes) {
                $sizeArray = [];
                if ($Attachments->extension != 'svg' && $Attachments->extension != 'gif') {
                    $img = Image::make($publicHtmlPath . '/disk/' . $path);
                    $img->backup();

                    // پیش‌نمایش 300x300
                    $img->fit(300, 300, function ($constraint) {
                        $constraint->upsize();
                    }, 'center');
                    $sizeArray['previewXL'] = 300;
                    $previewPath = $publicHtmlPath . '/disk/' . $used . '/300';
                    if (!File::exists($previewPath)) {
                        File::makeDirectory($previewPath, 0755, true, true);
                    }
                    $img->save($previewPath . '/' . $Attachments->file_name, 100);
                    $img->reset();

                    // ساخت اندازه‌های سفارشی
                    foreach ($sizes as $size) {
                        $img->reset();
                        $sizePath = $publicHtmlPath . '/disk/' . $used . '/' . (isset($size[4]) ? $size[4] : $size[0]);
                        if (!File::exists($sizePath)) {
                            File::makeDirectory($sizePath, 0755, true, true);
                        }
                        if ($size[2] == 'crop') {
                            $img->crop($size[0], $size[1]);
                        } elseif ($size[2] == 'fit') {
                            $img->fit($size[0], $size[1], function ($constraint) {
                                $constraint->upsize();
                            }, 'center');
                        } elseif ($size[2] == 'resize') {
                            $img->resize($size[0], $size[1], function ($constraint) {
                                $constraint->aspectRatio();
                                $constraint->upsize();
                            });
                        }
                        $savePath = $sizePath . '/' . $Attachments->file_name;
                        $img->save($savePath, 100);
                        $sizeArray[$size[3]] = isset($size[4]) ? $size[4] : $size[0];
                    }
                } else {
                    // برای svg و gif فقط کپی می‌کنیم
                    $file->storeAs($used . '/300', $Attachments->file_name, 'public');
                }
                $Attachments->sizes = json_encode($sizeArray);
            }
        } elseif ($Attachments->file_type == 'file') {
            // ساخت پوشه برای فایل‌های غیرتصویری
            $filePath = $publicHtmlPath . '/disk/' . $used;
            if (!File::exists($filePath)) {
                File::makeDirectory($filePath, 0755, true, true);
            }
            $file->storeAs($used, $Attachments->file_name, 'public');
        }

        $Attachments->save();

        return $Attachments->id;
    }
}
