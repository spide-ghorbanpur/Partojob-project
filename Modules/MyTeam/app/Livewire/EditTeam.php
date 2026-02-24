<?php

namespace Modules\MyTeams\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\Advertisements\Models\Advertisements;
use Modules\City\Models\City;
use Modules\ContractType\Models\ContractType;
use Modules\Education\Models\Education;
use Modules\JobGroup\Models\JobGroup;
use Modules\Military\Models\Military;
use Modules\Salary\Models\Salary;
use Modules\Team\Models\Team;
use Modules\WorkExperience\Models\WorkExperience;

class EditTeam extends Component
{
    public $data;


    use WithFileUploads;
    public $form = [];
    public $image;


    public function mount($id)
    {
        try {
            $this->dispatch('initSomething');
            $this->data = Team::find($id);

            $this->form['id'] = $id;
            $this->form = $this->data->toArray();
            $FileManagerResource = resolve('FileManagerResource');
            $this->form['current_image'] =  $this->form['image'];;

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا!');
        }
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('myteams::edit-team');
    }

    protected function rules()
    {
        return [
            'form.title' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.title' => 'نام و نام خانوادگی',
        'form.level' => 'سمت / تخصص',
        'image' => 'تصویر',
    ];

    public function formSubmit()
    {

        $this->validate();

        if ($this->image) {

            $this->validate([
                'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp'],
            ]);



            $destinationPath = public_path('../../disk/uploads');

            // اگر فولدر وجود ندارد، بساز
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            // نام یکتا برای فایل
            $filename = time() . '_' . $this->image->getClientOriginalName();

            // مسیر موقت فایل Livewire
            $tempPath = $this->image->getRealPath();

            // کپی فایل از tmp Livewire به public/disk
            copy($tempPath, $destinationPath . DIRECTORY_SEPARATOR . $filename);

            // مسیر قابل استفاده در HTML یا DB
            $filePath = 'disk/uploads/' . $filename;
            $this->form['image'] = $filePath;

        }

        try {
            $Resource = resolve('TeamResource');
            if ($Resource->update($this->form)) {
                $this->dispatch('initUpdate')->self();
                // $this->redirectRoute('panel.my-tems.list');
            }
            Toaster::success('أگهی شغلی ثبت شد.');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error($e->getMessage());
        }
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
