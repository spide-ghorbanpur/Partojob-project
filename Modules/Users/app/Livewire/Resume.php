<?php

namespace Modules\Users\Livewire;

use App\Models\User;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;
use Modules\Alarm\Models\Alarm;
use Modules\Article\Models\Article;
use Modules\Company\Models\Company;
use Morilog\Jalali\Jalalian;

class Resume extends Component
{

    public $id;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {


        $resume = \Modules\Resume\Models\Resume::where('user_id', $this->id )->first();
        $FileManagerResource = resolve('FileManagerResource');
        $Resume = [
            'name' => $resume->user->first_name . ' ' . $resume->user->last_name,
            'gender' => $resume->gender ?: 'ثبت نشده',
            'job_status' => $resume->job_status,
            'job_title' => $resume->job_title,
            'email' => $resume->user->email,
            'city' => $resume->city_tbl ? $resume->city_tbl->province . ' - ' . $resume->city_tbl->name : '',
            'neighborhood' => $resume->neighborhood,
            'marital_status' => $resume->marital_status,
            'military_status' => $resume->military_status,
            'plan' => $resume->plan,
            'birth_year' => $resume->birth_year,
            'avatar' => $FileManagerResource->getImage($resume->avatars_tbl, 'side_avatar', 'assets/images/panel/avatar-sample.svg'),
            'mobile' => $resume->user->mobile,
            'salaryprice' => $resume->salaryprice,
            'biography' => $resume->biography,
            'job_history' => $resume->job_history_tbl->map(function ($item) {
                return [
                    'job_title' => $item->job_title,
                    'company_name' => $item->company_name,
                    'from' => $this->translateMonth($item->from_month) . ' ' . $item->from_year,
                    'to' => $this->translateMonth($item->to_month) . ' ' . $item->to_year,
                    'on_working' => $item->on_working,
                ];
            })->toArray(),
            'education_history' => $resume->education_history_tbl->map(function ($item) {
                return [
                    'education' => $item->education_tbl->title,
                    'field_if_study' => $item->field_if_study,
                    'university_name' => $item->university_name,
                    'to_date' => $item->to_date,
                ];
            })->toArray(),
            'language_history' => $resume->language_history_tbl,
            'salary' => $resume->salary_tbl,
            'job_group' => $resume->job_group_tbl
        ];

        $selectedResume = $Resume;
        return view('users::resume', [
            'selectedResume' => $selectedResume,
        ])->layout('layouts.admin.master');;

    }
    public function translateMonth($month)
    {
        $months = [
            1 => 'فروردین',
            2 => 'اردیبهشت',
            3 => 'خرداد',
            4 => 'تیر',
            5 => 'مرداد',
            6 => 'شهریور',
            7 => 'مهر',
            8 => 'آبان',
            9 => 'آذر',
            10 => 'دی',
            11 => 'یهمن',
            12 => 'اسفند'
        ];

        return $months[$month] ?? $month;
    }


}
