<?php

namespace App\Livewire\Layouts\Panel;

use App\Models\User;
use Livewire\Component;

class Sidebar extends Component
{
    public $fullName;
    public $Avatar;
    public $role;
    protected $listeners = ['profile-updated' => '$refresh', 'avatar-updated' => 'updateProfileImage'];

    public function mount()
    {
        $user = User::select(['id', 'first_name', 'last_name'])
            ->where('id', auth()->id())
            ->with(['resume' => fn($query) => $query->select(['id', 'user_id', 'avatar'])])
            ->firstOrFail();

        $user->role = $user->getRoleNames()[0];

        $this->fullName = $user->first_name . ' ' . $user->last_name;

        $FileManagerResource = resolve('FileManagerResource');
        $this->dispatch('initSomething');
        if ($user->role == 'employer') {
            $this->Avatar = isset($user->company->avatars_tbl) ? $FileManagerResource->getPath($user->company->avatars_tbl) ?: $FileManagerResource->getPath($user->company->avatars_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
        }else {
            $this->Avatar = isset($user->resume->avatar_tbl) ? $FileManagerResource->getPath($user->resume->avatar_tbl) ?: $FileManagerResource->getPath($user->resume->avatar_tbl)['path'] : asset('assets/images/panel/avatar-sample.svg');
        }

        $this->role = $user->role;
    }

    public function updateProfileImage($avatar)
    {
        $this->Avatar = is_array($avatar) ? $avatar : asset($avatar);
    }

    public function render()
    {
        return view('layouts.panel.sidebar.sidebar');
    }

//    public function changeRole()
//    {
//        $user = \App\Models\User::find(auth()->user()->id);
//        $role = $user->getRoleNames()[0];
//        if ($role == 'job_seeker' || $role == 'employer') {
//            if ($role == 'job_seeker') {
//                $user->syncRoles('employer');
//            } elseif ($role == 'employer') {
//                $user->syncRoles('job_seeker');
//            }
//            $this->redirectRoute('panel.dashboard', navigate: true);
//        }
//    }
}
