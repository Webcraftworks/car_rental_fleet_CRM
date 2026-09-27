<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Administrator',
                'description' => 'Full system access.',
                'status' => 'active',
            ]
        );

        $admin = User::updateOrCreate(
            [
                'email' => 'admin@carrentalcrm.com',
            ],
            [
                'name' => 'System Admin',
                'password' => 'Admin@12345',
                'status' => 'active',
            ]
        );

        $admin->roles()->syncWithoutDetaching([
            $adminRole->id,
        ]);

        $permissionIds = Permission::query()
            ->where('status', 'active')
            ->whereNotIn('slug', ['roles.manage', 'permissions.manage'])
            ->pluck('id')
            ->toArray();

        $adminRole->permissions()->sync($permissionIds);
    }
}
