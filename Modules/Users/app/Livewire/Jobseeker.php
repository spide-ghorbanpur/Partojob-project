<?php

namespace Modules\Users\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;
use Modules\Alarm\Models\Alarm;
use Modules\Article\Models\Article;
use Modules\Company\Models\Company;

class Jobseeker extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $items = [];
    public $jobGrouparr = [];   // آرایه چک‌باکس‌ها
    public $jobGroups;
    public function mount()
    {
        $this->jobGroups = \Modules\JobGroup\Models\JobGroup::all();
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $UserResource = resolve('UserResource');
        $users = User::role('job_seeker')->orderBy('created_at', 'desc')->get() ;
        if ($jobGroupArr = request()->input('jobGrouparr')) {
            $users = $users->filter(function($user) use ($jobGroupArr) {
                // تبدیل jobs به آرایه با کلید jobId
                $jobIds = $user->jobs() ;

                foreach ($jobGroupArr as $jobId) {
                    if (array_key_exists($jobId, $jobIds)) return true;
                }
                return false;
            });
        }
        if (  request()->input('jobGrouparr')) {
            if(request()->input('action') == 'message' )
                if(!empty(request()->input('message')))
                {
                    foreach ($users as $user)
                    {
                        (new Alarm())->create(['body'=>request()->input('message') , 'user_id' => $user->id]);

                    }

                }

        }

        $users->transform(function($user) use ($UserResource) {
            return [
                'id' => $user->id,
                'name' => $user->first_name . ' ' . $user->last_name,
                'company' => $user->company->name  ,
                'jobs' => $user->jobs()  ,
                'userRole' => $UserResource->translateRole($user->getRoleNames()[0]),
                'registerDate' => \Morilog\Jalali\Jalalian::forge($user->created_at)->format('H:i - Y/m/d'),
            ];
        });



        return view('users::livewire.job_seeker', [
            'users' => $users,
        ]);
    }

    public function actionSubmit()
    {
        // آیتم‌های انتخاب‌شده
        $ids = array_keys(array_filter($this->items));
    
        if (count($ids) === 0) {
            Toaster::error('هیچ موردی انتخاب نشده است');
            return;
        }
    
        User::whereIn('id', $ids)->delete();
    
        // ریست انتخاب‌ها
        $this->items = [];
    
        Toaster::success('کاربران با موفقیت حذف شدند');
    }

}
