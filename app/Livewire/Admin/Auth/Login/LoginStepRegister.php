<?php

namespace App\Livewire\Admin\Auth\Login;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Modules\Company\Models\Company;
use Modules\Resume\Models\Resume;

class LoginStepRegister extends Component
{
    public $first_name;
    public $last_name;
    public $role;

    public $error = null;
    public $username;
    public $type;
    #[Validate('nullable|numeric|unique:users', as: 'شماره موبایل')]
    public $mobile;

    #[Validate('nullable|email|unique:users', as: 'آدرس ایمیل')]
    public $email;

    public function __construct()
    {
        if (session()->get('type')) {
            $this->type = session()->get('type');
        }
        if (session()->get('username')) {
            $this->username = session()->get('username');
            if ($this->type === 'mobile') {
                $this->mobile = session()->get('username');
            } elseif ($this->type === 'email') {
                $this->email = session()->get('username');
            }
        }

    }

    public function mount()
    {
        if (auth()->check()) {
            $this->redirectRoute('home');
        }
        if ($this->username === null) {
            $this->redirectRoute('login', navigate: true);
        }
    }

    public function registerSubmit()
    {
        $this->error = null;
        $this->dispatch('initUpdate');
        $this->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'role' => ['required'],
            'role.value' => ['required'],
        ], [], [
            'first_name' => 'نام',
            'last_name' => 'نام خانوادگی',
            'role' => 'نقش',
            'role.value' => 'نقش'
        ]);
        $this->validate();

        if ($this->mobile && !preg_match("/^[0]{1}[9]{1}[0-9]{2}[0-9]{3}[0-9]{4}$/", $this->mobile)) {
            return $this->error = 'شماره موبایل وارد شده صحیح نمی باشد';
        }

        $UserData = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'role' => isset($this->role['value']) ? $this->role['value'] : 'user',
        ];


        if ($this->type === 'mobile') {
            $UserData['mobile'] = $this->mobile;
        } elseif ($this->type === 'email') {
            $UserData['email'] = $this->email;
        }

        $user = User::create($UserData);
        $user->assignRole($UserData['role']);


        if ($user) {
            Company::create([
                'user_id' => $user->id
            ]);
            Resume::create(['user_id' => $user->id]);

            Auth::loginUsingId($user->id);
            session()->flash('user', $user->id);
            $this->redirectRoute('set-password', navigate: true);
        }
    }

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('admin.auth.login.login-step-register', [
            'usernameType' => $this->type === 'email' ? 'آدرس ایمیل' : 'شماره موبایل',
            'username' => $this->email ?: $this->mobile
        ]);
    }
}
