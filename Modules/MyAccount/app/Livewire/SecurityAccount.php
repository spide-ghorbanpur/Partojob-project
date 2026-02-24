<?php

namespace Modules\MyAccount\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class SecurityAccount extends Component
{
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    protected function rules()
    {
        return [
            'current_password' => 'required|string',
            'new_password' => [
                'required',
                'string',
                'confirmed',
//                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/'
            ],
        ];
    }

    protected $validationAttributes = [
        'current_password' => 'رمز عبور فعلی',
        'new_password' => 'رمز عبور جدید',
    ];

    public function formSubmit()
    {
        $this->validate();

        try {
            if (!\Hash::check($this->current_password, \Auth::user()->password)) {
                $this->addError('current_password', 'رمز عبور فعلی اشتباه است');
                return;
            }

            \Auth::user()->update([
                'password' => \Hash::make($this->new_password)
            ]);

            $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

            Toaster::success('رمز عبور با موفقیت تغییر یافت!');
        } catch (\Exception $e) {
            \Log::error('خطا در بروزرسانی: ' . $e->getMessage());
            Toaster::error('خطا در ذخیره تغییرات!');
        }
    }

    #[Layout('layouts.panel.master')]
    public function render()
    {
        return view('myaccount::security-account');
    }

}
