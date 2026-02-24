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

class LoginStepUsername extends Component
{
    #[Validate('required|min:3', as: 'ایمیل و یا شماره موبایل')]
    public $username;

    public $user = null;

    public $error = null;

    public function mount()
    {
        if (auth()->check()) {
            $this->redirectRoute('dashboard');
        }
    }

    public function convertPersianToEnglish($string)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        $output = str_replace($persian, $english, $string);
        return $output;
    }

    public function usernameSubmit()
    {
        $this->error = null;


        $this->username = $this->convertPersianToEnglish($this->username);

        $this->validate();

        if (filter_var($this->username, FILTER_VALIDATE_EMAIL)) {
            $this->validate([
                'username' => 'required|email',
            ], [], [
                'username' => 'ایمیل',
            ]);

            if (User::where('email', $this->username)->exists()) {
                $this->user = User::select('id', 'password', 'email')->where('email', $this->username)->first();
                if ($this->user->password) {
                    session()->flash('user', $this->user->id);
                    session()->flash('username', $this->username);
                    $this->redirectRoute('password', navigate: true);
                } else {
                    $code = rand(10000, 99999);
                    $otpConfirm = OTPConfirm::firstOrNew([
                        'username' => $this->username,
                        'type' => 'email',
                    ]);
                    $title = 'کد تایید جهت ورود به پلتفرم';
                    $body = 'کد تایید:' . $code;

                    $otpConfirm->code = $code;
                    if ($otpConfirm->save()) {
                        if (Mail::to($this->user->email)->send(new SendMailOTP($title, $body))) {
                            session()->flash('user', $this->user->id);
                            session()->flash('type', 'email');
                            session()->flash('username', $this->username);
                            $this->redirectRoute('confirm', navigate: true);
                        }
                    }
                }
            } else {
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
                        session()->flash('type', 'email');
                        session()->flash('username', $this->username);
                        $this->redirectRoute('confirm-otp', navigate: true);
                    }
                }
            }
        } elseif (is_numeric($this->username)) {
            $this->validate([
                'username' => 'required|numeric',
            ], [], [
                'username' => 'شماره موبایل',
            ]);
            if (preg_match("/^[0]{1}[9]{1}[0-9]{2}[0-9]{3}[0-9]{4}$/", $this->username)) {
                if (User::where('mobile', $this->username)->exists()) {
                    $this->user = User::select('id', 'password')->where('mobile', $this->username)->first();
                    if ($this->user->password) {
                        session()->flash('user', $this->user->id);
                        session()->flash('username', $this->username);
                        $this->redirectRoute('password', navigate: true);
                    } else {
                        $code = rand(10000, 99999);
                        $otpConfirm = OTPConfirm::firstOrNew([
                            'username' => $this->username,
                            'type' => 'mobile',
                        ]);

                        $otpConfirm->code = $code;
                        if ($otpConfirm->save()) {
                            if (SMSHandler::render('verify', $this->username, '', 'otppartojob', $code)) {
                                session()->flash('user', $this->user->id);
                                session()->flash('type', 'mobile');
                                session()->flash('username', $this->username);
                                $this->redirectRoute('confirm', navigate: true);
                            }
                        }
                    }
                } else {
                    $code = rand(10000, 99999);
                    $otpConfirm = OTPConfirm::firstOrNew([
                        'username' => $this->username,
                        'type' => 'mobile',
                    ]);

                    $otpConfirm->code = $code;
                    if ($otpConfirm->save()) {
                        if (SMSHandler::render('verify', $this->username, '', 'otppartojob', $code)) {
                            session()->flash('type', 'mobile');
                            session()->flash('username', $this->username);
                            $this->redirectRoute('confirm-otp', navigate: true);
                        }
                    }
                }
            } else {
                return $this->error = 'شماره موبایل وارد شده صحیح نمی باشد';
            }
        } else {
            return $this->error = 'مقدار وارد شده صحیح نمی باشد';
        }
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.login-step-username');
    }
}
