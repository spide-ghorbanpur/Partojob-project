<?php

namespace Modules\Company\Livewire;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\Company\Models\Company;
use Modules\FileManager\Http\Controllers\FileManagerController;

class CompanyEdit extends Component
{
    use WithFileUploads;

    public $form = [];
    public $sectionarr = [];
    public $CompanyData = [];
    public $avatar = null;
    public $cover = null;

    public function mount()
    {
        try {
            $this->CompanyData = auth()->user()->company;
            $this->form['name'] = $this->CompanyData->name;
            $this->form['subtitle'] = $this->CompanyData->subtitle;
            $this->form['website'] = $this->CompanyData->website;
            $this->form['personnel'] = $this->CompanyData->personnel;
            $this->form['biography'] = $this->CompanyData->biography != null ? $this->CompanyData->biography : "";
            $this->form['address'] = $this->CompanyData->address;
            $this->form['phone'] = $this->CompanyData->phone;
            $this->form['sections'] = is_array(json_decode($this->CompanyData->sections)) ? json_decode($this->CompanyData->sections) : [];
            $this->sectionarr = is_array(json_decode($this->CompanyData->sections)) ? json_decode($this->CompanyData->sections): [] ;

            $FileManagerResource = resolve('FileManagerResource');
            $this->form['current_avatar'] = isset($this->CompanyData->avatars_tbl) ? $FileManagerResource->getPath($this->CompanyData->avatars_tbl) ?: $FileManagerResource->getPath($this->CompanyData->avatars_tbl)['path'] : asset('assets/images/panel/avatar-company.svg');

            $this->form['current_cover'] = isset($this->CompanyData->cover_tbl) ? $FileManagerResource->getPath($this->CompanyData->cover_tbl) ?: $FileManagerResource->getPath($this->CompanyData->cover_tbl)['path'] : asset('assets/images/company-cover-3.png');
            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'پروفایل مورد نظر یافت نشد!');
        }
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('company::company-edit');
    }

    protected function rules()
    {
        return [
            'form.name' => ['required'],
           // 'form.website' =>  ['regex:/^(https?:\/\/)?([\w\-]+\.)+[a-zA-Z]{2,}$/i'],
        ];
    }

    protected $validationAttributes = [
        'form.name' => 'نام مرکز',
      //  'form.website' => 'وب سایت',
    ];


    public function formSubmit()
    {

        if (!$this->CompanyData) {
            abort(404);
        }
        if ($this->CompanyData->user_id != auth()->user()->id) {
            abort(403);
        }

        $this->form['personnel'] = $this->getSelectValue($this->form['personnel'] ?? null);
        $this->form['sections'] = $this->sectionarr;
        $this->validate();


        try {
            if ($this->avatar) {
                $this->form['avatar'] = FileManagerController::FileUploader(
                    $this->avatar,
                    'company/avatar',
                    [
                        [45, 45, 'fit', 'small'],
                        [90, 90, 'fit', 'small@2x'],
                        [58, 58, 'fit', 'side_avatar'],
                        [116, 116, 'fit', 'side_avatar@2x'],
                        [74, 74, 'fit', 'middle'],
                        [148, 148, 'fit', 'middle@2x'],
                    ]
                );
            }
            if ($this->cover) {
                $this->form['cover'] = FileManagerController::FileUploader(
                    $this->cover,
                    'company/cover',
                    [
                        [1500, 185, 'fit', 'cover'],
                        [3000, 370, 'fit', 'cover@2x'],
                    ]
                );
            }
            if (!$this->CompanyData->slug) {
                $this->form['slug'] = SlugService::createSlug(Company::class, 'slug', strtolower($this->form['name']));
            }

            if ($this->CompanyData->update($this->form)) {
                $this->dispatch('initUpdate')->self();
            }
            Toaster::success('پروفایل بروزرسانی شد.');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
