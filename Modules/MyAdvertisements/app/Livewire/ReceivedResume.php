<?php

namespace Modules\MyAdvertisements\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Advertisements\Models\Advertisements;
use Modules\MyAdvertisements\Models\AdvertisementsResume;
use Morilog\Jalali\Jalalian;

class ReceivedResume extends Component
{
    use WithPagination;

    public $selectedStatus = [];
    public $Advertisement;
    public $AdvertisementResume;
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
        $this->Advertisement = Advertisements::select('id', 'title', 'slug', 'status', 'company_id')->findOrFail($id);
        $AdvertisementsResumeList = AdvertisementsResume::select('advertisements_id','status')->get();

        $this->StatusList = [
            'not-reviewed' => [
                'name' => 'بررسی نشده',
                'color' => '#187bcb',
                'count' => $AdvertisementsResumeList->where('advertisements_id', $id)->where('status', 'not-reviewed')->count(),
            ],
            'reviewed' => [
                'name' => 'در انتظار تعیین وضعیت',
                'color' => '#bf7b11',
                'count' => $AdvertisementsResumeList->where('advertisements_id', $id)->where('status', 'reviewed')->count(),
            ],
            'accepted' => [
                'name' => 'تایید برای مصاحبه',
                'color' => '#0d7e3c',
                'count' => $AdvertisementsResumeList->where('advertisements_id', $id)->where('status', 'accepted')->count(),
            ],
            'rejected' => [
                'name' => 'رد شده',
                'color' => '#b61818',
                'count' => $AdvertisementsResumeList->where('advertisements_id', $id)->where('status', 'rejected')->count(),
            ],
        ];
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        $selected = array_map('str', $this->selectedStatus);
        $Resume = AdvertisementsResume::query()
            ->where('advertisements_id', $this->Advertisement->id)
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

        return view('myadvertisements::received-resume', [
            'Resume' => $Resume,
        ]);
    }

    protected function getStatusText($status)
    {
        return $this->StatusList[$status] ?? $status;
    }

    public function showResumeDetails($id)
    {
        $AdvertisementResume = AdvertisementsResume::findOrFail($id);
        $this->AdvertisementResume = $AdvertisementResume;
        if ($AdvertisementResume->advertisements_id == $this->Advertisement->id) {
            $FileManagerResource = resolve('FileManagerResource');
            if ($AdvertisementResume->status == 'not-reviewed') {
                $AdvertisementResume->update(['status' => 'reviewed']);
            }
            if ($AdvertisementResume->viewed == '0') {
                $AdvertisementResume->update(['viewed' => '1']);
            }

            $Resume = [
                'id' => $AdvertisementResume->id,
                'status' => $AdvertisementResume->status,
                'advertisement_title' => $this->Advertisement->title,
                'company_name' => $this->Advertisement->company->name,
                'status_handle' => $this->getStatusText($AdvertisementResume->status),
                'name' => $AdvertisementResume->resume->user->first_name . ' ' . $AdvertisementResume->resume->user->last_name,
                'gender' => $AdvertisementResume->resume->gender ?: 'ثبت نشده',
                'job_status' => $AdvertisementResume->resume->job_status,
                'job_title' => $AdvertisementResume->resume->job_title,
                'email' => $AdvertisementResume->resume->user->email,
                'city' => $AdvertisementResume->resume->city_tbl ? $AdvertisementResume->resume->city_tbl->province . ' - ' . $AdvertisementResume->resume->city_tbl->name : '',
                'neighborhood' => $AdvertisementResume->resume->neighborhood,
                'marital_status' => $AdvertisementResume->resume->marital_status,
                'military_status' => $AdvertisementResume->resume->military_status,
                'plan' => $AdvertisementResume->resume->plan,
                'birth_year' => $AdvertisementResume->resume->birth_year,
                'avatar' => $FileManagerResource->getImage($AdvertisementResume->resume->avatars_tbl, 'side_avatar', 'assets/images/panel/avatar-sample.svg'),
                'mobile' => $AdvertisementResume->resume->user->mobile,
                'salaryprice' => $AdvertisementResume->resume->salaryprice,
                'biography' => $AdvertisementResume->resume->biography,
                'job_history' => $AdvertisementResume->resume->job_history_tbl->map(function ($item) {
                    return [
                        'job_title' => $item->job_title,
                        'company_name' => $item->company_name,
                        'from' => $this->translateMonth($item->from_month) . ' ' . $item->from_year,
                        'to' => $this->translateMonth($item->to_month) . ' ' . $item->to_year,
                        'on_working' => $item->on_working,
                    ];
                })->toArray(),
                'education_history' => $AdvertisementResume->resume->education_history_tbl->map(function ($item) {
                    return [
                        'education' => $item->education_tbl->title,
                        'field_if_study' => $item->field_if_study,
                        'university_name' => $item->university_name,
                        'to_date' => $item->to_date,
                    ];
                })->toArray(),
                'language_history' => $AdvertisementResume->resume->language_history_tbl,
                'salary' => $AdvertisementResume->resume->salary_tbl,
                'job_group' => $AdvertisementResume->resume->job_group_tbl,
                'created_at' => Jalalian::forge($AdvertisementResume->created_at)->ago(),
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
        $this->AdvertisementResume = null;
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
        if ($this->AdvertisementResume->advertisements_id == $this->Advertisement->id) {
            $this->AdvertisementResume->update(['status' => 'accepted']);

            $this->dispatch('dataUpdated');

            $this->showResumeModal = false;
            $this->selectedResume = null;
            $this->AdvertisementResume = null;
        } else {
            abort(403);
        }
    }

    public function rejectRequest()
    {
        if ($this->AdvertisementResume->advertisements_id == $this->Advertisement->id) {
            $this->AdvertisementResume->update(['status' => 'rejected']);

            $this->dispatch('dataUpdated');

            $this->showResumeModal = false;
            $this->selectedResume = null;
            $this->AdvertisementResume = null;
        } else {
            abort(403);
        }
    }
}
