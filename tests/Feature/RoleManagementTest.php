<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Models\Agreement;
use App\Models\Owner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_roles_assign_permissions_and_view_catalog(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $permission = Permission::create(['name' => 'View Rentals', 'slug' => 'rentals.view', 'module' => 'rentals', 'status' => 'active']);

        $this->actingAs($superAdmin)
            ->get('/roles')
            ->assertOk()
            ->assertSee('Existing Roles')
            ->assertSee('data-role-delete-form', false)
            ->assertSee('Swal.fire', false)
            ->assertSee('रद्द करें');

        $this->post('/roles', ['name' => 'Rental Clerk', 'slug' => 'rental-clerk', 'description' => 'Bookings only'])
            ->assertRedirect('/roles');
        $role = Role::query()->where('slug', 'rental-clerk')->firstOrFail();

        $this->put('/roles/'.$role->id, [
            'name' => 'Rental Clerk',
            'description' => 'Bookings only',
            'status' => 'active',
            'permission_ids' => [$permission->id],
        ])->assertRedirect('/roles');

        $this->assertTrue($role->fresh()->permissions()->whereKey($permission->id)->exists());
        $this->get('/permissions')->assertOk()->assertSee('rentals.view')->assertSee('agreement-bills.view')->assertSee('Rental Clerk')->assertSee('अनुमतियाँ');
    }

    public function test_non_super_admin_cannot_manage_roles_or_assign_a_role_to_a_user(): void
    {
        $userManagerRole = Role::create(['name' => 'User Manager', 'slug' => 'user-manager', 'status' => 'active']);
        $usersCreate = Permission::create(['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users', 'status' => 'active']);
        $userManagerRole->permissions()->attach($usersCreate);
        $actor = User::factory()->create(['status' => 'active']);
        $actor->roles()->attach($userManagerRole);
        $targetRole = Role::create(['name' => 'Privileged', 'slug' => 'privileged', 'status' => 'active']);

        $this->actingAs($actor)->get('/roles')->assertForbidden()->assertSee("You don't have access to this page", false)->assertSee('तुम्हें इस पेज को खोलने की अनुमति नहीं है।');
        $this->get('/permissions')->assertForbidden();
        $this->from('/users/create')->post('/users', [
            'name' => 'Escalation Attempt',
            'email' => 'escalation@example.test',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'status' => 'active',
            'role_id' => $targetRole->id,
        ])->assertRedirect('/users/create')->assertSessionHasErrors('role_id');
        $this->assertDatabaseMissing('users', ['email' => 'escalation@example.test']);
    }

    public function test_user_header_only_shows_modules_granted_to_their_role(): void
    {
        $role = Role::create(['name' => 'Read Only Users', 'slug' => 'read-only-users', 'status' => 'active']);
        $usersView = Permission::create(['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users', 'status' => 'active']);
        $role->permissions()->attach($usersView);
        $user = User::factory()->create(['status' => 'active']);
        $user->roles()->attach($role);

        $this->actingAs($user)->get('/users')
            ->assertOk()
            ->assertSee('href="'.route('users.index').'"', false)
            ->assertDontSee('href="'.route('roles.index').'"', false)
            ->assertDontSee('href="'.route('permissions.index').'"', false);
    }

    public function test_super_admin_can_revoke_agreement_delete_and_it_blocks_ui_and_direct_url(): void
    {
        $superAdmin = $this->makeSuperAdmin();
        $role = $superAdmin->roles()->where('slug', 'super-admin')->firstOrFail();
        $viewPermission = Permission::create(['name' => 'View Agreements', 'slug' => 'agreements.view', 'module' => 'agreements', 'status' => 'active']);
        $deletePermission = Permission::create(['name' => 'Delete Agreements', 'slug' => 'agreements.delete', 'module' => 'agreements', 'status' => 'active']);
        $role->permissions()->attach($viewPermission);
        $owner = Owner::factory()->create();
        $agreement = Agreement::create([
            'owner_id' => $owner->id,
            'agreement_series' => 'AGR-REVOKE-001',
            'start_date' => '2026-09-01',
            'end_date' => '2027-09-01',
            'monthly_rent' => 1000,
            'status' => 'active',
        ]);

        $this->assertFalse($superAdmin->fresh()->can('permission', 'agreements.delete'));
        $this->actingAs($superAdmin)->getJson('/agreements/list')
            ->assertOk()
            ->assertJsonMissing(['data-crm-action' => 'delete']);
        $this->deleteJson('/agreements/'.$agreement->id)->assertForbidden();
        $this->assertDatabaseHas('agreements', ['id' => $agreement->id]);
        $this->assertTrue($superAdmin->fresh()->can('permission', 'roles.manage'));
    }

    public function test_unknown_route_renders_the_bilingual_not_found_page(): void
    {
        $user = $this->makeSuperAdmin();

        $this->actingAs($user)->get('/route-that-does-not-exist')
            ->assertNotFound()
            ->assertSee('Page not found')
            ->assertSee('यह पेज नहीं मिला। लिंक जाँचें या वापस जाएँ।');
    }

    private function makeSuperAdmin(): User
    {
        $role = Role::create(['name' => 'Super Administrator', 'slug' => 'super-admin', 'status' => 'active']);
        $role->permissions()->attach([
            Permission::create(['name' => 'Manage Roles', 'slug' => 'roles.manage', 'module' => 'users', 'status' => 'active'])->id,
            Permission::create(['name' => 'View Permissions', 'slug' => 'permissions.manage', 'module' => 'users', 'status' => 'active'])->id,
        ]);
        $user = User::factory()->create(['status' => 'active']);
        $user->roles()->attach($role);
        return $user;
    }
}
