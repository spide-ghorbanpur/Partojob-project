<?php

namespace Modules\Advertisements\Livewire\Admin;

use App\Livewire\Layouts\WebPages\Footer\PageFooter;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;

class AdvertisementsList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $action;
    public $items = [];


    #[Layout('layouts.admin.master')]
    public function render(Request $request)
    {
        $FileManagerResource = resolve('FileManagerResource');
        $Advertisements = Advertisements::query();
         if( $request->input('user_id'))
         {
             $Advertisements =   $Advertisements->where('user_id', $request->input('user_id'));

         }

        $Advertisements =$Advertisements->orderBy('created_at', 'desc')->paginate(20);
        if (count($Advertisements)) {
            $Advertisements->transform(function ($Article) {
                return [
                    'id' => $Article->id,
                    'title' => $Article->title,
                    'company' => $Article->company->name,
                    'all_resumes' => $Article->resumes()->count(),
                    'not_reviewed_resumes' => $Article->resumes()->where('status', 'not-reviewed')->count(),
                    'reviewed_resumes' => $Article->resumes()->where('status', 'reviewed')->count(),
                    'accepted_resumes' => $Article->resumes()->where('status', 'accepted')->count(),
                    'status' => $this->statusTranslate($Article->status),
                    'slug' => $Article->slug,
                    'public_url' => route('advertisements.show', $Article->slug),
                    'created_at' => \Morilog\Jalali\Jalalian::forge($Article->created_at)->format('H:i - Y/m/d'),
                ];
            });
        }


        return view('advertisements::admin.advertisements-list',[
            'Advertisements' => $Advertisements,
        ]);
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        $this->action = request()->input('action');


        if ( count($this->items) > 0 && count($this->items)) {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                Advertisements::find($key)->delete();

                if (++$i === $numItems) {
                    Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
        }
        return redirect()->to(url()->previous());
    }

    private function statusTranslate($status)
    {
        switch ($status) {
            case 'pre_publishing':
                return [
                    'title' => 'در انتظار انتشار',
                    'color' => '#e68e19'
                ];
            case 'draft':
                return [
                    'title' => 'پیش نویس',
                    'color' => '#586b79'
                ];
            case 'disabled':
                return [
                    'title' => 'غیرفعال',
                    'color' => '#586b79'
                ];
            case 'published':
                return [
                    'title' => 'منتشر شده',
                    'color' => '#044a83'
                ];
            case 'expired':
                return [
                    'title' => 'منقضی شده',
                    'color' => '#b61818'
                ];
            default:
                return [
                    'title' => $status,
                    'color' => '#044a83'
                ];
        }
    }
}
