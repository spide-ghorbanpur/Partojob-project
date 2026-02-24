<?php

namespace Modules\ContractType\Livewire\Admin;

use Cviebrock\EloquentSluggable\Services\SlugService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\ContractType\Models\ContractType;

class ContractTypeCreate extends Component
{
    public $form = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('contracttype::admin.contract-type-create');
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

        if (!empty($this->form['contract_type_slug'])) {
            $this->form['contract_type_slug'] = SlugService::createSlug(ContractType::class, 'contract_type_slug', strtolower($this->form['contract_type_slug']));
        } else {
            $this->form['contract_type_slug'] = SlugService::createSlug(ContractType::class, 'contract_type_slug', strtolower($this->form['contract_type_name']));
        }

        if (ContractType::create($this->form)) {
            \Toaster::success('نوع قرارداد ایجاد شد.');
            $this->redirectRoute('resources.contract_type.list', navigate: true);
            $this->dispatch('initUpdate');
        }
    }
}
