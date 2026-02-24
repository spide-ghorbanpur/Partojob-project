<?php

namespace App\Livewire\Admin\Auth\Login;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;

class LoginStepPassword extends Component
{
    public $error = null;
    public $user;
    public $username;
    #[Validate('required|min:6', as: 'رمز عبور')]
    public $password;

    public function __construct()
    {
        if (session()->get('user')) {
            $this->user = session()->get('user');
        }
        if (session()->get('username')) {
            $this->username = session()->get('username');
        }
    }

    public function mount()
    {
        if ($this->user === null) {
            $this->redirectRoute('login', navigate: true);
        }
    }

    public function passwordSubmit()
    {
        $this->error = null;
        $this->validate();

        $user = User::find($this->user);

        if (Hash::check($this->password, $user->password)) {
            if (Auth::loginUsingId($user->id)) {
//                if (auth()->user()->hasRole('job_seeker')) {
//                  return  $this->redirectRoute('advertisements');
//                }elseif  (auth()->user()->hasRole('employer')) {
//
//                    if(Advertisements::where('company_id', auth()->user()->company->id)->where('status','!=','expired')->count() > 0)
//                    {
//
//                        return  $this->redirectRoute('panel.my-advertisements.list');
//                    }
//
//                } else {
//                    return $this->redirectRoute('dashboard');
//                }
                return  $this->redirectRoute('home');
            }
        } else {
            $this->error = 'رمز عبور اشتباه است';
        }
    }

    public function forgetPasswordSubmit()
    {
        session()->flash('username', $this->username);
        $this->redirectRoute('forget-password', navigate: false);
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.login-step-password');
    }
}
