<?php

namespace Modules\Users\Livewire;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Masmerise\Toaster\Toaster;

class UserEdit extends Component
{
    public $error = null;
    public $form = [];
    public $user;
    #[Validate('nullable|min:6', as: 'رمز عبور')]
    public $password;
    #[Validate('nullable|required_with:password|same:password|min:6', as: 'تایید رمز عبور')]
    public $password_confirmation;

    public function mount(User $user, $id)
    {
        $this->dispatch('initSomething');
        $this->user = $user->find($id);
        $this->form['id'] = $id;
        $this->form['first_name'] = $this->user->first_name;
        $this->form['last_name'] = $this->user->last_name;
        $this->form['email'] = $this->user->email;
        $this->form['mobile'] = $this->user->mobile;
        $this->form['role'] = isset($this->user->getRoleNames()[0]) ? $this->user->getRoleNames()[0] : 'user';
    }

    protected function rules()
    {
        return [
            'form.first_name' => ['required', 'min:3',],
            'form.last_name' => ['required', 'min:3',],
            'form.email' => ['nullable', 'email', 'min:3', 'required_without:form.mobile', 'unique:users,email,' . $this->user->id,],
            'form.mobile' => ['nullable', 'numeric', 'min:3', 'required_without:form.email', 'unique:users,mobile,' . $this->user->id, 'regex:/^[0]{1}[9]{1}[0-9]{2}[0-9]{3}[0-9]{4}$/',],
        ];
    }

    protected $validationAttributes = [
        'form.first_name' => 'نام',
        'form.last_name' => 'نام خانوادگی',
        'form.email' => 'ایمیل',
        'form.mobile' => 'شماره موبایل',
    ];

    public function formSubmit()
    {
        $this->error = null;
        $this->validate();
        if ($this->password) {
            $this->form['password'] = $this->password;
        }
        $this->form['role'] = (isset($this->form['role']['value']) ? $this->form['role']['value'] : (isset($this->form['role']) ? $this->form['role'] : null)) ?: 'user' ;

        $Resource = resolve('UserResource');
        if ($Resource->update($this->form)) {
            $this->reset('password');
            $this->reset('password_confirmation');
            Toaster::success('کاربر بروزرسانی شد!');
        }
    }

    #[Layout('layouts.admin.master')]
    public function render()
    {
        return view('users::user-edit');
    }
}
