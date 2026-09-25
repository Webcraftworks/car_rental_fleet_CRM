<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'View Dashboard',
                'slug' => 'dashboard.view',
                'module' => 'dashboard',
            ],
            [
                'name' => 'View Users',
                'slug' => 'users.view',
                'module' => 'users',
            ],
            [
                'name' => 'Create Users',
                'slug' => 'users.create',
                'module' => 'users',
            ],
            [
                'name' => 'Edit Users',
                'slug' => 'users.edit',
                'module' => 'users',
            ],
            [
                'name' => 'Delete Users',
                'slug' => 'users.delete',
                'module' => 'users',
            ],
            [
                'name' => 'View Owners',
                'slug' => 'owners.view',
                'module' => 'owners',
            ],
            [
                'name' => 'Create Owners',
                'slug' => 'owners.create',
                'module' => 'owners',
            ],
            [
                'name' => 'Edit Owners',
                'slug' => 'owners.edit',
                'module' => 'owners',
            ],
            [
                'name' => 'Delete Owners',
                'slug' => 'owners.delete',
                'module' => 'owners',
            ],
            [
                'name' => 'View Agreements',
                'slug' => 'agreements.view',
                'module' => 'agreements',
            ],
            [
                'name' => 'Create Agreements',
                'slug' => 'agreements.create',
                'module' => 'agreements',
            ],
            [
                'name' => 'Edit Agreements',
                'slug' => 'agreements.edit',
                'module' => 'agreements',
            ],
            [
                'name' => 'Delete Agreements',
                'slug' => 'agreements.delete',
                'module' => 'agreements',
            ],
        ];

        foreach ($permissions as $permission) {
            \App\Models\Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                [
                    'name' => $permission['name'],
                    'module' => $permission['module'],
                    'status' => 'active',
                ]
            );
        }
    }
}
