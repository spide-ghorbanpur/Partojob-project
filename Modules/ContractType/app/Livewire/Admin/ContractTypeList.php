<?php

namespace Modules\ContractType\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\ContractType\Models\ContractType;

class ContractTypeList extends Component
{
    public $action;
    public $items = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        $ContractType = ContractType::paginate(20);
        if (count($ContractType)) {
            $ContractType->transform(function ($ContractType) {
                return [
                    'id' => $ContractType->id,
                    'title' => $ContractType->contract_type_name,
                    'slug' => $ContractType->contract_type_slug,
                ];
            });
        }

        return view('contracttype::admin.contract-type-list',[
            'ContractType' => $ContractType,
        ]);
    }

    public function actionSubmit()
    {
        $this->dispatch('initUpdate');
        if (  count($this->items) > 0 && count($this->items)) {
            $numItems = count($this->items);
            $i = 0;

            foreach ($this->items as $key => $item) {
                ContractType::find($key)->delete();

                if (++$i === $numItems) {
                    \Toaster::success('موارد انتخاب شده حذف شد!');
                }
            }
        }
        return redirect()->to(url()->previous());
    }
}
