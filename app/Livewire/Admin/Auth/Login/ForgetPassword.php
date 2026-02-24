<?php

namespace App\Livewire\Admin\Auth\Login;

use App\Livewire\Utils\SMSHandler;
use App\Mail\SendMailOTP;
use App\Models\OTPConfirm;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ForgetPassword extends Component
{
    #[Validate('required|min:3', as: 'ایمیل و یا شماره موبایل')]
    public $username;
    public $user = null;
    public $error = null;

    public function __construct()
    {
        if (session()->get('username')) {
            $this->username = session()->get('username');
        }
    }
    public function mount()
    {
        if (auth()->check()) {
            $this->redirectRoute('dashboard');
        }
    }

    public function formSubmit()
    {
        $this->error = null;
        $this->validate();

        if (filter_var($this->username, FILTER_VALIDATE_EMAIL)) {
            $this->validate([
                'username' => 'required|email',
            ], [], [
                'username' => 'ایمیل',
            ]);
            $user = User::select('id', 'email')->where('email', $this->username)->first();
            if ($user->exists()) {
                $code = rand(10000, 99999);
                $otpConfirm = OTPConfirm::firstOrNew([
                    'username' => $this->username,
                    'type' => 'email',
                ]);
                $title = 'کد تایید جهت ورود به پلتفرم';
                $body = 'کد تایید:' . $code;

                $otpConfirm->code = $code;
                if ($otpConfirm->save()) {
                    if (Mail::to($this->username)->send(new SendMailOTP($title, $body))) {
                        session()->flash('user', $user->id);
                        session()->flash('type', 'email');
                        session()->flash('username', $this->username);
                        $this->redirectRoute('otp-forget-password', navigate: true);
                    }
                }

            }else {
                $this->error = 'کاربری با این اطلاعات یافت نشد!';
            }
        } elseif (is_numeric($this->username)) {
            $this->validate([
                'username' => 'required|numeric',
            ], [], [
                'username' => 'شماره موبایل',
            ]);
            if (preg_match("/^[0]{1}[9]{1}[0-9]{2}[0-9]{3}[0-9]{4}$/", $this->username)) {
                $user = User::select('id', 'mobile')->where('mobile', $this->username)->first();
                if ($user->exists()) {
                    $code = rand(10000, 99999);
                    $otpConfirm = OTPConfirm::firstOrNew([
                        'username' => $this->username,
                        'type' => 'mobile',
                    ]);

                    $otpConfirm->code = $code;
                    if ($otpConfirm->save()) {
                        if (SMSHandler::render('verify', $this->username, '', 'otppartojob', $code)) {
                            session()->flash('user', $user->id);
                            session()->flash('type', 'mobile');
                            session()->flash('username', $this->username);
                            $this->redirectRoute('otp-forget-password', navigate: true);
                        }
                    }
                } else {
                    $this->error = 'کاربری با این اطلاعات یافت نشد!';
                }
            }
        }
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.forget-password');
    }
}
