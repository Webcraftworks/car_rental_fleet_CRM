<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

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
                'name' => 'View Customers',
                'slug' => 'customers.view',
                'module' => 'customers',
            ],
            [
                'name' => 'Create Customers',
                'slug' => 'customers.create',
                'module' => 'customers',
            ],
            [
                'name' => 'Edit Customers',
                'slug' => 'customers.edit',
                'module' => 'customers',
            ],
            [
                'name' => 'Delete Customers',
                'slug' => 'customers.delete',
                'module' => 'customers',
            ],
            [
                'name' => 'View Rentals',
                'slug' => 'rentals.view',
                'module' => 'rentals',
            ],
            [
                'name' => 'Create Rentals',
                'slug' => 'rentals.create',
                'module' => 'rentals',
            ],
            [
                'name' => 'Edit Rentals',
                'slug' => 'rentals.edit',
                'module' => 'rentals',
            ],
            [
                'name' => 'Delete Rentals',
                'slug' => 'rentals.delete',
                'module' => 'rentals',
            ],
            [
                'name' => 'Record Rental Payments',
                'slug' => 'rentals.payments',
                'module' => 'rentals',
            ],
            [
                'name' => 'View Agreements',
                'slug' => 'agreements.view',
                'module' => 'agreements',
            ],
            [
                'name' => 'View Owner Agreement Bills',
                'slug' => 'agreement-bills.view',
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
            [
                'name' => 'View Vehicles',
                'slug' => 'vehicles.view',
                'module' => 'vehicles',
            ],
            [
                'name' => 'Create Vehicles',
                'slug' => 'vehicles.create',
                'module' => 'vehicles',
            ],
            [
                'name' => 'Edit Vehicles',
                'slug' => 'vehicles.edit',
                'module' => 'vehicles',
            ],
            [
                'name' => 'Delete Vehicles',
                'slug' => 'vehicles.delete',
                'module' => 'vehicles',
            ],
            [
                'name' => 'Manage Vehicle Maintenance',
                'slug' => 'vehicles.maintenance',
                'module' => 'vehicles',
            ],
            [
                'name' => 'View Reports',
                'slug' => 'reports.view',
                'module' => 'reports',
            ],
            [
                'name' => 'Manage Settings',
                'slug' => 'settings.manage',
                'module' => 'settings',
            ],
            [
                'name' => 'Manage Roles',
                'slug' => 'roles.manage',
                'module' => 'users',
            ],
            [
                'name' => 'View Permissions',
                'slug' => 'permissions.manage',
                'module' => 'users',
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

        $adminRole = Role::query()->where('slug', 'admin')->first();
        if ($adminRole) {
            $protectedPermissions = \App\Models\Permission::query()
                ->whereIn('slug', ['roles.manage', 'permissions.manage'])
                ->pluck('id');
            $adminRole->permissions()->detach($protectedPermissions);
        }

        $superAdminRole = Role::query()->where('slug', 'super-admin')->first();
        if ($superAdminRole) {
            $superAdminRole->permissions()->sync(\App\Models\Permission::query()->where('status', 'active')->pluck('id')->all());
        }
    }
}
