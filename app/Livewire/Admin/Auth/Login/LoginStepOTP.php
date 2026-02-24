<?php

namespace App\Livewire\Admin\Auth\Login;

use App\Livewire\Utils\SMSHandler;
use App\Mail\SendMailOTP;
use App\Models\OTPConfirm;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;

class LoginStepOTP extends Component
{
    #[Validate('required', as: 'کد تایید')]
    public $form = [];

    public $error = null;

    public $user;
    public $username;
    public $type;

    public function __construct()
    {
        if (session()->get('user')) {
            $this->user = session()->get('user');
        }
        if (session()->get('type')) {
            $this->type = session()->get('type');
        }
        if (session()->get('username')) {
            $this->username = session()->get('username');
        }
    }

    public function mount()
    {
        if ($this->user) {
            $this->dispatch('initSomething');
        } else {
            $this->redirectRoute('login', navigate: true);
        }
    }

    public function otpSubmit()
    {
        if (is_array($this->form)) {
            $code = implode('', array_values($this->form));

            $otpConfirm = OTPConfirm::where('username', $this->username)->where('type', $this->type)->first();
            if ($otpConfirm->code == $code) {
                $user = User::find($this->user);
                Auth::loginUsingId($user->id);
                if (auth()->check()) {
//                    if (auth()->user()->hasRole('job_seeker')) {
//                        return  $this->redirectRoute('advertisements');
//                    }elseif  (auth()->user()->hasRole('employer')) {
//                        if(Advertisements::where('company_id', auth()->user()->company->id)->where('status','!=','expired')->count() > 0)
//                        {
//                            return  $this->redirectRoute('panel.my-advertisements.list');
//                        }
//                    } else {
//                        return $this->redirectRoute('dashboard');
//                    }
                    return $this->redirectRoute('home');

                }
            } else {
                $this->error = 'کد وارد شده صحیح نمی باشد.';
            }

        }
    }

    public function otpResend()
    {
        $code = rand(10000, 99999);
        $otpConfirm = OTPConfirm::firstOrNew([
            'username' => $this->username,
            'type' => $this->type,
        ]);

        $otpConfirm->code = $code;
        if ($otpConfirm->save()) {
            if ($this->type === 'mobile') {
                SMSHandler::render('verify', $this->username, '', 'otppartojob', $code);
            } elseif ($this->type === 'email') {
                $title = 'کد تایید جهت ورود به پلتفرم';
                $body = 'کد تایید:' . $code;
                Mail::to($this->username)->send(new SendMailOTP($title, $body));
            }
        }
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.login-step-otp');
    }
}
