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
        $adminRole = Role::where('slug', 'admin')->firstOrFail();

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

        // Assign Admin role to user
        $admin->roles()->syncWithoutDetaching([
            $adminRole->id,
        ]);

        // Assign all currently available permissions to Admin role
        $adminRole->permissions()->sync(
            Permission::where('status', 'active')->pluck('id')->toArray()
        );
    }
}
