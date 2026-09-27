<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserStatusUiTest extends TestCase
{
    use RefreshDatabase;
    public function test_active_and_inactive_users_render_status_badges_with_crm_classes(): void
    {
        $activeUser = User::factory()->make([
            'name' => 'Active User',
            'email' => 'active@example.com',
            'status' => 'active',
        ]);

        $inactiveUser = User::factory()->make([
            'name' => 'Inactive User',
            'email' => 'inactive@example.com',
            'status' => 'inactive',
        ]);

        $html = view('users.partials.table', [
            'users' => collect([$activeUser, $inactiveUser]),
        ])->render();

        $this->assertStringContainsString('crm-status-badge crm-status-active', $html);
        $this->assertStringContainsString('crm-status-badge crm-status-inactive', $html);
        $this->assertStringNotContainsString('crm-status-badge active', $html);
        $this->assertStringNotContainsString('crm-status-badge inactive', $html);
    }

    public function test_current_user_delete_action_is_hidden_for_own_account(): void
    {
        $user = User::factory()->make([
            'id' => 1,
            'name' => 'Current User',
            'email' => 'current@example.com',
            'status' => 'active',
        ]);
        $user->setRelation('roles', collect());

        Gate::before(fn () => true);

        $this->actingAs($user);

        $html = view('users.partials.table', [
            'users' => collect([$user]),
        ])->render();

        $this->assertStringNotContainsString('data-crm-action="delete"', $html);
        $this->assertStringContainsString('You cannot delete your own account', $html);
    }

    public function test_store_user_redirects_to_users_index_for_browser_submission(): void
    {
        $this->withoutExceptionHandling();

        $superAdmin = User::factory()->create(['status' => 'active']);
        $superAdminRole = Role::factory()->create(['name' => 'Super Administrator', 'slug' => 'super-admin', 'status' => 'active']);
        $superAdmin->roles()->attach($superAdminRole);
        $superAdminRole->permissions()->attach([
            Permission::create(['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users', 'status' => 'active'])->id,
            Permission::create(['name' => 'Manage Roles', 'slug' => 'roles.manage', 'module' => 'users', 'status' => 'active'])->id,
        ]);
        $role = Role::factory()->create([
            'name' => 'Administrator',
            'slug' => 'administrator',
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin);

        $response = $this->post('/users', [
            'name' => 'Browser User',
            'email' => 'browser@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'status' => 'active',
            'role_id' => $role->id,
        ]);

        $response->assertRedirect('/users');
    }

    public function test_header_user_dropdown_shows_name_email_status_and_roles(): void
    {
        $user = User::factory()->create([
            'name' => 'Dropdown User',
            'email' => 'dropdown@example.com',
            'status' => 'active',
        ]);
        $role = Role::factory()->create([
            'name' => 'Fleet Manager',
            'slug' => 'fleet-manager',
            'status' => 'active',
        ]);
        $user->roles()->attach($role);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/users');

        $response->assertOk()
            ->assertDontSee('crm-user-info', false)
            ->assertSee('data-bs-toggle="dropdown"', false)
            ->assertSee('crm-nav-dropdown', false)
            ->assertSee('crm-mobile-nav-group', false)
            ->assertSee('Fleet <span class="crm-hindi-translation">(बेड़ा)</span>', false)
            ->assertSee('href="'.route('rentals.index').'"', false)
            ->assertSee('Rentals <span class="crm-hindi-translation">(किराये)</span>', false)
            ->assertSee('aria-label="Open account menu for Dropdown User"', false)
            ->assertSee('bi-person-fill', false)
            ->assertSee('Dropdown User')
            ->assertSee('dropdown@example.com')
            ->assertSee('crm-dropdown-account-status', false)
            ->assertSee('crm-status-badge crm-status-active', false)
            ->assertSee('crm-dropdown-role', false)
            ->assertSee('Fleet Manager')
            ->assertSee('उपयोगकर्ता')
            ->assertDontSee('Role:', false)
            ->assertDontSee('>Status<', false);

        $this->get('/users/create')
            ->assertOk()
            ->assertSee('मूल जानकारी')
            ->assertSee('खाते की जानकारी');

        $listResponse = $this->getJson('/users/list')->assertOk();
        $this->assertStringContainsString('उपयोगकर्ता', $listResponse->json('html'));
    }
}
