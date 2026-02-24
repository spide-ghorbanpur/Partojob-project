<?php

namespace App\Livewire\Admin\Auth\Login;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Modules\Advertisements\Models\Advertisements;

class LoginStepSetPassword extends Component
{
    public $user;

    #[Validate('required|min:6', as: 'رمز عبور')]
    public $password;
    #[Validate('required_with:password|same:password|min:6', as: 'تایید رمز عبور')]
    public $password_confirmation;

    public function __construct()
    {
        if (session()->get('user')) {
            $this->user = session()->get('user');
        }
    }

    public function mount()
    {
        if (auth()->check() === false) {
            $this->redirectRoute('dashboard');
        }
        if ($this->user === null) {
            $this->redirectRoute('login', navigate: true);
        }
    }

    public function setPasswordSubmit()
    {
        $this->error = null;
        $this->validate();

        $user = User::find($this->user);

        if ($user->update(['password' => Hash::make($this->password)])) {
//            if (auth()->user()->hasRole('job_seeker')) {
//                return    $this->redirectRoute('panel.resume.builder');
//            }elseif  (auth()->user()->hasRole('employer')) {
//                if(Advertisements::where('company_id', auth()->user()->company->id)->where('status','!=','expired')->count() > 0)
//                {
//                    return  $this->redirectRoute('panel.my-advertisements.list');
//                }
//            } else {
//                return  $this->redirectRoute('dashboard');
//            }
            return $this->redirectRoute('home');
        }
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.login-step-set-password');
    }
}
