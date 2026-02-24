<?php

namespace Modules\Resume\Livewire\Widget\Languages;

use Livewire\Component;
use Masmerise\Toaster\Toaster;

class LanguagesUpdateModal extends Component
{
    public $modalID = '';
    public $data = [];
    public $form = [];
    protected $listeners = ['languagesUpdated' => 'refreshData'];

    public function refreshData()
    {
        $this->skipRender();
        $this->render();
    }


    public function mount()
    {
        $this->form['id'] = $this->data->id;
        $this->form['name'] = $this->data->name;
        $this->form['level'] = $this->data->level;
    }

    public function render()
    {
        return view('resume::widget.languages.languages-update-modal');
    }

    protected function rules()
    {
        return [
            'form.name' => ['required', 'min:3',],
            'form.level' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.name' => 'نام',
        'form.level' => 'سطح',
    ];

    public function formSubmit()
    {
        $this->dispatch('initUpdate');
        $this->form['level'] = $this->getSelectValue($this->form['level'] ?? null);
        $this->validate();

        try {
            $data = [
                'name' => $this->form['name'],
                'level' => $this->form['level'],
            ];

            \Modules\Languages\Models\Languages::find($this->data->id)->update($data);

            Toaster::success('زبان بروزرسانی شد!');
            $this->dispatch('close-modal');
            $this->dispatch('initUpdate');
            $this->dispatch('languagesUpdated');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    private function getSelectValue($month)
    {
        return is_array($month) ? $month['value'] : $month;
    }

    public function removeHistory()
    {
        try {
            \Modules\Languages\Models\Languages::find($this->data->id)->delete();
            $this->dispatch('languagesUpdated');
            Toaster::success('زبان حذف شد!');
            $this->dispatch('close-modal');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }
}
