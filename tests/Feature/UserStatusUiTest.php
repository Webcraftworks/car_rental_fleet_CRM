<?php

namespace Tests\Feature;

use App\Models\User;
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

        $user = User::factory()->make([
            'name' => 'Browser User',
            'email' => 'browser@example.com',
            'status' => 'active',
        ]);

        $role = \App\Models\Role::factory()->create([
            'name' => 'Administrator',
            'slug' => 'administrator',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user);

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
}
