<?php

namespace Modules\Resume\Livewire\Widget;

use App\Models\User;
use Livewire\Component;
use Modules\City\Models\City;

class ContactInfo extends Component
{
    public $form = [];

    public function mount()
    {
        try {
            $this->User = User::select(['id', 'mobile', 'email'])
                ->where('id', auth()->id())->firstOrFail();


            $this->form['mobile'] = $this->User->mobile;
            $this->form['email'] = $this->User->email;

            $this->dispatch('initSomething');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404, 'کاربر مورد نظر یافت نشد!');
        }
    }


    public function render()
    {
        return view('resume::widget.contact-info');
    }
}
