<?php
namespace Modules\Partoyar\Livewire\Admin; // اصلاح شد

use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Masmerise\Toaster\Toaster;
use Modules\FileManager\Http\Controllers\FileManagerController;
use Modules\Partoyar\Models\Partoyarjs;
use Modules\Team\Models\Team;
use Modules\City\Models\City;
use Modules\ContractType\Models\ContractType;
use Modules\Education\Models\Education;
use Modules\JobGroup\Models\JobGroup;
use Modules\Military\Models\Military;
use Modules\Salary\Models\Salary;
use Modules\WorkExperience\Models\WorkExperience;

class List_request extends Component
{
    public $data;

    public $jobGrouparr = [];   // آرایه چک‌باکس‌ها
    public $form = [];
    public $image;


    public function mount($id)
    {
        $FileManagerResource = resolve('FileManagerResource');
        try {
            $this->dispatch('initSomething');
            $this->data = Partoyarjs::find($id);
            $this->data['company_name'] = $this->data->user->company->name ?? 'نامشخص';
           $this->data['avatar'] = $FileManagerResource->getImage($this->data->user->company->avatars_tbl, 'small', 'assets/images/panel/avatar-company.svg');
            $this->form['id'] = $id;
            $this->form = $this->data->toArray();


        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $list = \Modules\Partoyar\Models\Partoyar_rel::where('partoyar_id',$this->data['id'])->orderBy('created_at', 'DESC')->paginate(20);

        return view('partoyar::admin.listrequest',[
        'list' => $list
        ]);
    }

    protected function rules()
    {
        return [
            'form.title' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.title' => '  عنوان    ',

    ];

    public function deleteTeam($id)
    {
        $item = Partoyarjs::find($id);

        if (!$item) {
            session()->flash('error', 'آیتم مورد نظر پیدا نشد.');
            return;
        }

        $item->delete();

        session()->flash('message', 'آیتم با موفقیت حذف شد.');

        // بروزرسانی جدول
        //  $this->emit('teamDeleted');
    }
    private function getSelectValue($value)
    {
        return is_array($value) ? $value['value'] : $value;
    }
}
