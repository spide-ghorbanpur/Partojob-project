<?php

namespace Modules\ContractType\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;
use Modules\ContractType\Models\ContractType;

class ContractTypeEdit extends Component
{
    public $form = [];
    public $data;

    public function mount($id)
    {
        try {
            $this->dispatch('initSomething');
            $this->data = ContractType::find($id);

            if (empty($this->data)) {
                Toaster::error('نوع قرارداد یافت نشد!');
                $this->redirectRoute('resources.contract_type.list');
            } else {
                $this->dispatch('initSomething');

                $this->form['id'] = $id;
                $this->form = $this->data->toArray();
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'خطا در پردازش اطلاعات!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('contracttype::admin.contract-type-edit');
    }

    protected function rules()
    {
        return [
            'form.contract_type_name' => ['required', 'min:1',],
        ];
    }

    protected $validationAttributes = [
        'form.contract_type_name' => 'عنوان نوع قرارداد',
    ];

    public function formSubmit()
    {
        $this->validate();

        try {
            if (empty($this->form['contract_type_slug'])) {
                $this->form['contract_type_slug'] = SlugService::createSlug(ContractType::class, 'contract_type_slug', strtolower($this->form['contract_type_name']));
            } else {
                if ($this->data['contract_type_slug'] != $this->form['contract_type_slug']) {
                    $this->form['contract_type_slug'] = SlugService::createSlug(ContractType::class, 'contract_type_slug', strtolower($this->form['contract_type_slug']));
                }
            }

            if (ContractType::find($this->data->id)->update($this->form)) {
                \Toaster::success('نوع قرارداد بروزرسانی شد.');
                $this->dispatch('initUpdate');
            }
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
