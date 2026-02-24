<?php

namespace Modules\Users\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;
use Modules\Article\Models\Article;
use Modules\Company\Models\Company;

class Employer extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $UserResource = resolve('UserResource');
        $users = User::role('employer')->orderBy('created_at', 'desc')->paginate(6);
        $users->getCollection()->transform(function($user) use ($UserResource) {
            return [
                'id' => $user->id,
                'name' => $user->first_name . ' ' . $user->last_name,
                'company' => $user->company->name  ,
                'userRole' => $UserResource->translateRole($user->getRoleNames()[0]),
                'registerDate' => \Morilog\Jalali\Jalalian::forge($user->created_at)->format('H:i - Y/m/d'),
            ];
        });

        return view('users::employers', [
            'users' => $users,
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
               $user = User::find($key);
               User::find($key)->delete();
               Company::where('user_id',$key)->delete();
               Advertisements::where('user_id',$key)->delete();
               Article::where('user_id',$key)->delete();
               Advertisements::where('company_id',$user->company->id)->delete();
               Company::where('user_id',$key)->delete();
                if (++$i === $numItems) {
                    Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
            return redirect()->to(url()->previous());
        }
    }

}
