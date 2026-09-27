<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CrmNotification;
use App\Models\Rental;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class NotificationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_generate_for_due_rental_and_can_be_marked_read(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = Customer::create(['name' => 'Alert Customer', 'phone' => '9999999999', 'status' => 'active']);
        $vehicle = Vehicle::create(['name' => 'Alert Sedan', 'registration_number' => 'ALERT-001', 'status' => 'available']);
        Rental::create([
            'rental_number' => 'RNT-ALERT-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => now()->startOfDay()->addHour(),
            'expected_return_at' => now()->addDay(),
            'rate' => 1000,
            'billable_units' => 1,
            'base_amount' => 1000,
            'total_amount' => 1000,
            'balance_amount' => 1000,
            'status' => 'confirmed',
        ]);
        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/notifications')->assertOk();
        $response->assertJsonPath('success', true)
            ->assertJsonPath('unread_count', 2);
        $this->assertDatabaseCount('crm_notifications', 2);

        $notification = CrmNotification::query()->firstOrFail();
        $this->patchJson('/notifications/'.$notification->id.'/read')->assertOk();
        $this->assertNotNull($notification->fresh()->read_at);
        $this->patchJson('/notifications/read-all')->assertOk();
        $this->assertSame(0, CrmNotification::query()->whereNull('read_at')->count());
    }

    public function test_notifications_do_not_expose_modules_without_view_permission(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = Customer::create(['name' => 'Restricted Customer', 'phone' => '8888888888', 'status' => 'active']);
        $vehicle = Vehicle::create(['name' => 'Restricted Sedan', 'registration_number' => 'RESTRICTED-001', 'status' => 'available']);
        Rental::create([
            'rental_number' => 'RNT-RESTRICTED-001', 'customer_id' => $customer->id, 'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily', 'starts_at' => now()->startOfDay()->addHour(), 'expected_return_at' => now()->addDay(),
            'rate' => 1000, 'billable_units' => 1, 'base_amount' => 1000, 'total_amount' => 1000, 'balance_amount' => 1000, 'status' => 'confirmed',
        ]);

        $this->actingAs($user)->getJson('/notifications')->assertOk()->assertJsonPath('unread_count', 0);
        $this->assertDatabaseCount('crm_notifications', 0);
    }
}
