<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AgreementManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_agreement_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Manager',
            'email' => 'agreement.manager@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/agreements');

        $response->assertStatus(200);
        $response->assertSee('Owner Agreements');
    }

    public function test_agreement_list_endpoint_returns_structured_payload(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Analyst',
            'email' => 'agreement.analyst@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/agreements/list');

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'html',
            'pagination',
            'meta',
        ]);
    }

    public function test_agreement_can_be_created(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Creator',
            'email' => 'agreement.creator@example.com',
            'status' => 'active',
        ]);

        $owner = Owner::factory()->create();

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->post('/agreements', [
            'agreement_reference' => 'AGR-2026-001',
            'owner_id' => $owner->id,
            'vehicle_reference' => 'SUV-101',
            'start_date' => '2026-09-01',
            'end_date' => '2027-09-01',
            'monthly_rent' => 3200.00,
            'payment_due_day' => 5,
            'security_deposit' => 12000.00,
            'terms' => 'Standard owner agreement terms and conditions',
            'status' => 'draft',
            'renewal_option' => 'auto_renewal',
        ]);

        $response->assertRedirect('/agreements');
        $this->assertDatabaseHas('agreements', [
            'agreement_reference' => 'AGR-2026-001',
            'owner_id' => $owner->id,
        ]);
    }
}
