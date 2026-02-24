<?php

namespace Modules\MyTeams\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Teams\Models\Teams;
use Modules\MyTeams\Models\TeamsResume;
use Morilog\Jalali\Jalalian;

class ReceivedResume extends Component
{
    use WithPagination;

    public $selectedStatus = [];
    public $Team;
    public $TeamResume;
    public $showResumeModal = false;
    public $selectedResume = null;
    public $StatusList;
    protected $queryString = ['search', 'selectedStatus'];
    protected $listeners = ['dataUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->skipRender();
        $this->render();
    }

    public function mount($id)
    {
        $this->Team = Team::select('id', 'title', 'slug', 'status', 'company_id')->findOrFail($id);
        $TeamsResumeList = TeamsResume::select('teams_id','status')->get();

        $this->StatusList = [
            'not-reviewed' => [
                'name' => 'بررسی نشده',
                'color' => '#187bcb',
                'count' => $TeamsResumeList->where('teams_id', $id)->where('status', 'not-reviewed')->count(),
            ],
            'reviewed' => [
                'name' => 'در انتظار تعیین وضعیت',
                'color' => '#bf7b11',
                'count' => $TeamsResumeList->where('teams_id', $id)->where('status', 'reviewed')->count(),
            ],
            'accepted' => [
                'name' => 'تایید برای مصاحبه',
                'color' => '#0d7e3c',
                'count' => $TeamsResumeList->where('teams_id', $id)->where('status', 'accepted')->count(),
            ],
            'rejected' => [
                'name' => 'رد شده',
                'color' => '#b61818',
                'count' => $TeamsResumeList->where('teams_id', $id)->where('status', 'rejected')->count(),
            ],
        ];
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        $selected = array_map('str', $this->selectedStatus);
        $Resume = TeamsResume::query()
            ->where('teams_id', $this->Team->id)
            ->orderBy('created_at', 'DESC')
            ->when(!empty($selected) && !in_array('all', $selected), fn($q) => $q->whereIn('status', $selected))->paginate(20)
            ->through(function ($item) {
                $FileManagerResource = resolve('FileManagerResource');
                return [
                    'id' => $item->id,
                    'status' => $item->status,
                    'status_handle' => $this->getStatusText($item->status),
                    'job_title' => $item->resume->job_title,
                    'name' => $item->resume->user->first_name . ' ' . $item->resume->user->last_name,
                    'gender' => $item->resume->gender ?: 'ثبت نشده',
                    'avatar' => $FileManagerResource->getImage($item->resume->avatars_tbl, 'side_avatar', 'assets/images/panel/avatar-sample.svg'),
                    'created_at' => Jalalian::forge($item->created_at)->ago(),
                ];
            });

        return view('myteams::received-resume', [
            'Resume' => $Resume,
        ]);
    }

    protected function getStatusText($status)
    {
        return $this->StatusList[$status] ?? $status;
    }

    public function showResumeDetails($id)
    {
        $TeamResume = TeamsResume::findOrFail($id);
        $this->TeamResume = $TeamResume;
        if ($TeamResume->teams_id == $this->Team->id) {
            $FileManagerResource = resolve('FileManagerResource');
            if ($TeamResume->status == 'not-reviewed') {
                $TeamResume->update(['status' => 'reviewed']);
            }
            if ($TeamResume->viewed == '0') {
                $TeamResume->update(['viewed' => '1']);
            }

            $Resume = [
                'id' => $TeamResume->id,
                'status' => $TeamResume->status,
                'team_title' => $this->Team->title,
                'company_name' => $this->Team->company->name,
                'status_handle' => $this->getStatusText($TeamResume->status),
                'name' => $TeamResume->resume->user->first_name . ' ' . $TeamResume->resume->user->last_name,
                'gender' => $TeamResume->resume->gender ?: 'ثبت نشده',
                'job_status' => $TeamResume->resume->job_status,
                'job_title' => $TeamResume->resume->job_title,
                'email' => $TeamResume->resume->user->email,
                'city' => $TeamResume->resume->city_tbl ? $TeamResume->resume->city_tbl->province . ' - ' . $TeamResume->resume->city_tbl->name : '',
                'neighborhood' => $TeamResume->resume->neighborhood,
                'marital_status' => $TeamResume->resume->marital_status,
                'military_status' => $TeamResume->resume->military_status,
                'birth_year' => $TeamResume->resume->birth_year,
                'avatar' => $FileManagerResource->getImage($TeamResume->resume->avatars_tbl, 'side_avatar', 'assets/images/panel/avatar-sample.svg'),
                'mobile' => $TeamResume->resume->user->mobile,
                'biography' => $TeamResume->resume->biography,
                'job_history' => $TeamResume->resume->job_history_tbl->map(function ($item) {
                    return [
                        'job_title' => $item->job_title,
                        'company_name' => $item->company_name,
                        'from' => $this->translateMonth($item->from_month) . ' ' . $item->from_year,
                        'to' => $this->translateMonth($item->to_month) . ' ' . $item->to_year,
                        'on_working' => $item->on_working,
                    ];
                })->toArray(),
                'education_history' => $TeamResume->resume->education_history_tbl->map(function ($item) {
                    return [
                        'education' => $item->education_tbl->title,
                        'field_if_study' => $item->field_if_study,
                        'university_name' => $item->university_name,
                        'to_date' => $item->to_date,
                    ];
                })->toArray(),
                'language_history' => $TeamResume->resume->language_history_tbl,
                'salary' => $TeamResume->resume->salary_tbl,
                'job_group' => $TeamResume->resume->job_group_tbl,
                'created_at' => Jalalian::forge($TeamResume->created_at)->ago(),
            ];

            $this->dispatch('dataUpdated');

            $this->selectedResume = $Resume;
            $this->showResumeModal = true;
        } else {
            abort(403);
        }
    }

    public function closeResumeModal()
    {
        $this->showResumeModal = false;
        $this->selectedResume = null;
        $this->TeamResume = null;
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

    public function acceptRequest()
    {
        if ($this->TeamResume->teams_id == $this->Team->id) {
            $this->TeamResume->update(['status' => 'accepted']);

            $this->dispatch('dataUpdated');

            $this->showResumeModal = false;
            $this->selectedResume = null;
            $this->TeamResume = null;
        } else {
            abort(403);
        }
    }

    public function rejectRequest()
    {
        if ($this->TeamResume->teams_id == $this->Team->id) {
            $this->TeamResume->update(['status' => 'rejected']);

            $this->dispatch('dataUpdated');

            $this->showResumeModal = false;
            $this->selectedResume = null;
            $this->TeamResume = null;
        } else {
            abort(403);
        }
    }
}
