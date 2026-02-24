<?php

namespace Modules\AppSetting\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\AppSetting\Models\AppSetting;

class GeneralSetting extends Component
{
    public $form = [];

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('appsetting::general-setting');
    }
    public function mount()
    {
        // اگر میخواید مقدار از دیتابیس بیاد
        $this->form['site_title'] = AppSetting::where('meta_key', 'site_title')->value('meta_value') ?? '';
        $this->form['about'] = AppSetting::where('meta_key', 'about')->value('meta_value') ?? '';
        $this->form['partoyar_rule'] = AppSetting::where('meta_key', 'partoyar_rule')->value('meta_value') ?? '';
        $this->form['address'] = AppSetting::where('meta_key', 'address')->value('meta_value') ?? '';
        $this->form['phone'] = AppSetting::where('meta_key', 'phone')->value('meta_value') ?? '';
        $this->form['mobile'] = AppSetting::where('meta_key', 'mobile')->value('meta_value') ?? '';
        $this->form['whatsapp'] = AppSetting::where('meta_key', 'whatsapp')->value('meta_value') ?? '';
    }
    protected function rules()
    {
        return [
            'form.site_title' => ['required'],
        ];
    }

    protected $validationAttributes = [
        'form.site_title' => 'عنوان پلتفرم',
    ];

    public function formSubmit()
    {
        $this->validate();
        foreach ($this->form as $key => $data) {
           AppSetting::updateOrCreate(
                ['meta_key' => $key],
                ['meta_value' => $data ]
            );
        }

        session()->flash('message', 'تمام اطلاعات با موفقیت ذخیره شد.');
    }
}
