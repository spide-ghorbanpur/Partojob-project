<?php

namespace Modules\Users\app\Providers\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserResourceService
{
    public function create($userData)
    {
        if (isset($userData['password'])) {
            $userData['password'] = Hash::make($userData['password']);
        }

        $user = User::create($userData);
        $user->assignRole($userData['role']);
        return $user;
    }

    public function update($userData)
    {
        $user = User::find($userData['id']);

        if (isset($userData['password'])) {
            $userData['password'] = Hash::make($userData['password']);
        }


        if ($user->update($userData)) {
            $user->syncRoles($userData['role']);
        }

        return $user;
    }

    public function translateRole($string)
    {
        return match ($string) {
            'admin' => 'مدیر',
            'user' => 'کاربر',
            'employer' => 'کارفرما',
            'job_seeker' => 'همکار',
        };
    }
}
