<?php

namespace Modules\Team\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Team\Models\Team;

class TeamList extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $action;
    public $items = [];


    #[Layout('layouts.admin.master')]
    public function render()
    {
        $FileManagerResource = resolve('FileManagerResource');
        $Team = Team::select('id', 'title', 'slug', 'status', 'created_at')->orderBy('created_at', 'desc')->paginate(20);
        if (count($Team)) {
            $Team->transform(function ($Article) {
                return [
                    'id' => $Article->id,
                    'title' => $Article->title,
                    'status' => $this->statusTranslate($Article->status),
                    'slug' => $Article->slug,
                    'created_at' => \Morilog\Jalali\Jalalian::forge($Article->created_at)->format('H:i - Y/m/d'),
                ];
            });
        }


        return view('team::admin.team-list',[
            'Team' => $Team,
        ]);
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        if (isset($this->action) && $this->action['value'] === 'delete' && count($this->items) > 0 && count($this->items)) {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                Team::find($key)->delete();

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
