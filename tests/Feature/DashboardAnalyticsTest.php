<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class DashboardAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Dashboard User',
            'email' => 'dashboard@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard')
            ->assertSee('कुल बेड़ा')
            ->assertSee("currency: 'INR'", false);
    }

    public function test_dashboard_analytics_endpoint_returns_structured_payload(): void
    {
        $user = User::factory()->create([
            'name' => 'Analytics User',
            'email' => 'analytics@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/dashboard/analytics');

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'period',
            'kpis',
            'charts',
            'tables',
        ]);
    }
}
