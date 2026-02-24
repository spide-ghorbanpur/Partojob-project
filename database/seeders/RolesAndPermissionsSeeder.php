<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['admin', 'support', 'employer', 'job_seeker'];
        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }

        // ایجاد دسترسی‌ها
        $permissions = ['view_admin_panel', 'manage_users'];
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // اختصاص دسترسی به نقش پشتیبانی (Support)
        $supportRole = Role::findByName('support');
        $supportRole->givePermissionTo(['view_admin_panel']);

        // اختصاص دسترسی به ادمین
        $adminRole = Role::findByName('admin');
        $adminRole->givePermissionTo(Permission::all());
    }
}
