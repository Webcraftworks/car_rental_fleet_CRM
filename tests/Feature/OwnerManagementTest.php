<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class OwnerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Manager',
            'email' => 'owner.manager@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/owners');

        $response->assertStatus(200);
        $response->assertSee('Owners');
    }

    public function test_owner_list_endpoint_returns_structured_payload(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Analytics',
            'email' => 'owner.analytics@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/owners/list');

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'html',
            'pagination',
            'meta',
        ]);
    }

    public function test_owner_can_be_created(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Creator',
            'email' => 'owner.creator@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->post('/owners', [
            'name' => 'Apex Motors',
            'email' => 'owners@apexmotors.com',
            'phone' => '+1234567890',
            'registration_number' => 'OWN-2026-001',
            'status' => 'active',
            'agreement_state' => 'active',
            'monthly_payout' => 5200.00,
            'address' => '12 Prime Avenue',
            'city' => 'Dubai',
            'country' => 'UAE',
        ]);

        $response->assertRedirect('/owners');
        $this->assertDatabaseHas('owners', [
            'email' => 'owners@apexmotors.com',
            'registration_number' => 'OWN-2026-001',
        ]);
    }
}
