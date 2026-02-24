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

class Edit extends Component
{
    public $data;


    public $form = [];
    public $image;


    public function mount($id)
    {
        try {
            $this->dispatch('initSomething');
            $this->data = Partoyarjs::find($id);

            $this->form['id'] = $id;
            $this->form = $this->data->toArray();


        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('partoyar::admin.edit');
    }

    protected function rules()
    {
        return [
            'form.title' => ['required'],
            'form.job_group_id' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.title' => '  عنوان    ',
        'form.job_group_id' => 'دسته شغلی',

    ];

    public function formSubmit()
    {

        $this->validate();


        try {


                $data = [
                    'status' =>   $this->form['status'],
                    'title' =>   $this->form['title'],
                    'description' => $this->form['description'] ?? null,
                    'date_from' => $this->form['date_from']?? null,
                    'date_to' => $this->form['date_to']?? null,
                    'time_from' =>  $this->form['time_from']?? null,
                    'time_to' => $this->form['time_to']?? null,
                    'price' =>  $this->form['price']?? null,
                    'percace' => $this->form['percace']?? 0,
                    'job_group_id' => $this->form['job_group_id']?? 0,
                ];
                (Partoyarjs::find( $this->form['id']))->update($data);
                Toaster::success('بروزرسانی انحام شد');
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
