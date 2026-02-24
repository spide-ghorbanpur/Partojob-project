<?php

namespace Modules\Users\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class UserCreate extends Component
{
    public $error = null;
    public $form = [];
    public $user;
    #[Validate('required|min:6', as: 'رمز عبور')]
    public $password;
    #[Validate('required|required_with:password|same:password|min:6', as: 'تایید رمز عبور')]
    public $password_confirmation;

    public function mount()
    {
        $this->dispatch('initSomething');
    }

    protected function rules()
    {
        return [
            'form.first_name' => ['required', 'min:3',],
            'form.last_name' => ['required', 'min:3',],
            'form.email' => ['nullable', 'email', 'min:3', 'required_without:form.mobile', 'unique:users,email'],
            'form.mobile' => ['nullable', 'numeric', 'min:3', 'required_without:form.email', 'unique:users,mobile', 'regex:/^[0]{1}[9]{1}[0-9]{2}[0-9]{3}[0-9]{4}$/',],
            'form.role' => ['required',],
        ];
    }

    protected $validationAttributes = [
        'form.first_name' => 'نام',
        'form.last_name' => 'نام خانوادگی',
        'form.email' => 'ایمیل',
        'form.mobile' => 'شماره موبایل',
        'form.role' => 'نقش کاربر',
    ];

    public function formSubmit()
    {
        $this->dispatch('initUpdate');
        $this->error = null;
        $this->validate();
        $Resource = resolve('UserResource');
        $this->form['password'] = $this->password;
        $this->form['role'] = (isset($this->form['role']['value']) ? $this->form['role']['value'] : (isset($this->form['role']) ? $this->form['role'] : null)) ?: 'user' ;
        if ($Resource->create($this->form)) {
            $this->reset('password');
            $this->reset('password_confirmation');
            Toaster::success('کاربر ایجاد شد!');
            $this->redirectRoute('users', navigate: true);
            $this->dispatch('initUpdate');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('users::user-create');
    }
}
