<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::query()->updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'name' => 'Super Administrator',
                'description' => 'Full system access, including role and permission management.',
                'status' => 'active',
            ]
        );
        $role->permissions()->sync(Permission::query()->where('status', 'active')->pluck('id')->all());

        User::query()->where('email', 'admin@carrentalcrm.com')->first()?->roles()->syncWithoutDetaching([$role->id]);
    }
}
