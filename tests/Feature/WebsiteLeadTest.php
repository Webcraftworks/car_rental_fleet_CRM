<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class WebsiteLeadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        $this->app['url']->forceRootUrl('http://localhost');
    }

    public function test_car_enquiry_saves_phone_and_vehicle_and_is_visible_in_crm(): void
    {
        $vehicleId = $this->createVehicle();

        $response = $this->postJson(route('website.leads.store'), [
            'phone' => '98765 43210',
            'vehicle_id' => $vehicleId,
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true);
        $whatsAppUrl = $response->json('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/917827621249?text=', $whatsAppUrl);
        parse_str((string) parse_url($whatsAppUrl, PHP_URL_QUERY), $whatsAppQuery);
        $this->assertStringContainsString('Car: Website Test Car', $whatsAppQuery['text']);
        $this->assertStringContainsString('My contact number: +919876543210', $whatsAppQuery['text']);

        $this->assertDatabaseHas('website_leads', [
            'phone' => '+919876543210',
            'vehicle_id' => $vehicleId,
            'vehicle_name' => 'Website Test Car',
            'vehicle_details' => "Variant: Touring\nYear: 2024\nCategory: SUV\nFuel: Petrol\nSeating: 5 seats\nDaily rate: ₹1,500 per day",
        ]);
        $this->assertNotContains('ip_address', DB::getSchemaBuilder()->getColumnListing('website_leads'));

        Gate::before(fn () => true);
        $this->actingAs(User::factory()->create(['status' => 'active']))
            ->get(route('website-leads.index'))
            ->assertOk()
            ->assertSee('+919876543210')
            ->assertSee('Website Test Car')
            ->assertSee('Call')
            ->assertSee('WhatsApp');
    }

    public function test_unavailable_car_and_invalid_phone_cannot_create_a_lead(): void
    {
        $vehicleId = $this->createVehicle('maintenance');

        $this->postJson(route('website.leads.store'), [
            'phone' => '+91 98765 43210',
            'vehicle_id' => $vehicleId,
        ])->assertUnprocessable();

        $availableVehicleId = $this->createVehicle();
        $this->postJson(route('website.leads.store'), [
            'phone' => '123',
            'vehicle_id' => $availableVehicleId,
        ])->assertUnprocessable();

        $this->assertDatabaseCount('website_leads', 0);
    }

    private function createVehicle(string $status = 'available'): int
    {
        $ownerId = DB::table('owners')->insertGetId([
            'name' => 'Website Test Owner',
            'email' => 'owner-'.$status.'-'.uniqid().'@example.test',
            'owner_series' => 'OWNER-'.strtoupper(uniqid()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('vehicles')->insertGetId([
            'owner_id' => $ownerId,
            'name' => 'Website Test Car',
            'registration_number' => 'CAR-'.strtoupper(uniqid()),
            'make' => 'Test Make',
            'model' => 'Test Model',
            'variant' => 'Touring',
            'year' => 2024,
            'fuel_type' => 'Petrol',
            'seating_capacity' => 5,
            'category' => 'SUV',
            'daily_rate' => 1500,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
