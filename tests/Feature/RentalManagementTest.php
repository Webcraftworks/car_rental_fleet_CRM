<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Rental;
use App\Models\RentalCharge;
use App\Models\RentalPayment;
use App\Models\RentalInspectionPhoto;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\RentalBookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_pages_and_ajax_list_render(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/rentals')
            ->assertOk()
            ->assertSee('Rentals & Bookings')
            ->assertSee('किराये और बुकिंग');

        $this->getJson('/rentals/list')
            ->assertOk()
            ->assertJsonStructure(['success', 'html', 'pagination', 'meta'])
            ->assertJsonPath('meta.total', 0);

        $this->get('/rentals/create')
            ->assertOk()
            ->assertSee('Rental Schedule')
            ->assertSee('data-enable-time="true"', false)
            ->assertSee('data-rental-preview="total"', false)
            ->assertSee('INR');
    }

    public function test_rental_form_prefills_vehicle_rate_and_preserves_saved_schedule_on_edit(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        $vehicle->update(['daily_rate' => 2345.67]);
        Gate::before(fn () => true);

        $start = now()->addDays(30)->setTime(10, 30, 0);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $booking['pickup_location'] = 'North Airport Terminal';
        $booking['dropoff_location'] = 'Central Station';

        $this->actingAs($user)
            ->get('/rentals/create')
            ->assertOk()
            ->assertSee('data-daily-rate="2345.67"', false);

        $this->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->getJson(route('rentals.available-vehicles', [
            'starts_at' => $end->copy()->addDays(5)->format('Y-m-d H:i:s'),
            'expected_return_at' => $end->copy()->addDays(6)->format('Y-m-d H:i:s'),
        ]))
            ->assertOk()
            ->assertJsonPath('vehicles.0.daily_rate', '2345.67');

        $this->get(route('rentals.edit', $rental))
            ->assertOk()
            ->assertSee('value="'.$start->format('Y-m-d H:i').'"', false)
            ->assertSee('value="'.$end->format('Y-m-d H:i').'"', false)
            ->assertSee('value="North Airport Terminal"', false)
            ->assertSee('value="Central Station"', false)
            ->assertSee('data-daily-rate="2345.67"', false);
    }

    public function test_booking_return_date_must_be_after_pickup_calendar_day(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $booking = $this->bookingData($customer, $vehicle, $start, $start->copy()->addHours(6));

        $this->actingAs($user)
            ->from('/rentals/create')
            ->post('/rentals', $booking)
            ->assertRedirect('/rentals/create')
            ->assertSessionHasErrors('expected_return_at');
    }

    public function test_rental_invoice_contains_customer_vehicle_charges_and_payment_summary(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(2)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $booking['advance_paid'] = 500;
        $booking['security_deposit'] = 2000;
        $booking['additional_charges'] = 300;
        $this->actingAs($user)->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->get(route('rentals.invoice', $rental))
            ->assertOk()
            ->assertSee('Invoice Number')
            ->assertSee($customer->name)
            ->assertSee($vehicle->registration_number)
            ->assertSee('Additional Charges')
            ->assertSee('₹300.00')
            ->assertSee('Print / Save PDF')
            ->assertSee('Balance');
        $this->assertNotNull($rental->fresh()->invoice_number);
    }

    public function test_confirmed_booking_calculates_amounts_and_updates_related_records(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(3);
        $data = $this->bookingData($customer, $vehicle, $start, $end);
        $data['discount'] = 100;
        $data['additional_charges'] = 200;
        $data['tax_amount'] = 50;
        $data['security_deposit'] = 4000;
        $data['advance_paid'] = 500;
        $data['total_amount'] = 1;
        $data['balance_amount'] = 0;

        $this->actingAs($user)
            ->post('/rentals', $data)
            ->assertRedirect('/rentals');

        $rental = Rental::query()->firstOrFail();
        $this->assertSame('confirmed', $rental->status);
        $this->assertSame(3, $rental->billable_units);
        $this->assertSame('3000.00', $rental->base_amount);
        $this->assertSame('3150.00', $rental->total_amount);
        $this->assertSame('2650.00', $rental->balance_amount);
        $this->assertNotSame('1', $rental->total_amount);
        $this->assertDatabaseHas('rental_payments', [
            'rental_id' => $rental->id,
            'category' => 'rental',
            'transaction_type' => 'payment',
            'amount' => 500,
            'reference' => 'Booking advance',
        ]);
        $this->assertSame('reserved', $vehicle->fresh()->status);
        $this->assertDatabaseHas('rental_histories', [
            'rental_id' => $rental->id,
            'event_type' => 'created',
            'new_status' => 'confirmed',
        ]);

        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertSee($rental->rental_number)
            ->assertSee('₹3,150.00')
            ->assertSee('₹2,650.00');

        $this->get('/customers/'.$customer->id)
            ->assertOk()
            ->assertSee($rental->rental_number);
        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertSee($rental->rental_number);
    }

    public function test_editing_rental_cannot_change_advance_without_a_payment_transaction(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $booking['advance_paid'] = 500;
        $this->actingAs($user)->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->get('/rentals/'.$rental->id.'/edit')
            ->assertOk()
            ->assertSee($vehicle->registration_number);

        $this->put('/rentals/'.$rental->id, array_merge($booking, [
            'advance_paid' => 1500,
        ]))->assertRedirect('/rentals');

        $this->assertSame('500.00', $rental->fresh()->advance_paid);
        $this->assertEquals(500.0, (float) $rental->fresh()->payments()->where('category', 'rental')->sum('amount'));
        $this->assertSame('1500.00', $rental->fresh()->balance_amount);
    }

    public function test_completed_rental_can_be_edited_without_changing_its_status(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->subDays(10)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $rental = Rental::create([
            'rental_number' => 'RNT-COMPLETED-EDIT-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => $start,
            'expected_return_at' => $end,
            'completed_at' => $end,
            'rate' => 1000,
            'billable_units' => 2,
            'base_amount' => 2000,
            'total_amount' => 2000,
            'balance_amount' => 2000,
            'status' => 'completed',
        ]);

        $this->actingAs($user)
            ->get('/rentals/'.$rental->id.'/edit')
            ->assertOk()
            ->assertSee('Completed (पूरा)')
            ->assertSee($vehicle->registration_number);

        $payload = $this->bookingData($customer, $vehicle, $start, $end);
        $payload['status'] = 'completed';
        $payload['notes'] = 'Corrected note for completed rental.';

        $this->put('/rentals/'.$rental->id, $payload)
            ->assertRedirect('/rentals');

        $this->assertSame('completed', $rental->fresh()->status);
        $this->assertSame('Corrected note for completed rental.', $rental->fresh()->notes);
        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertSee('Edit Booking');
    }

    public function test_booking_can_optionally_upload_terms_document_and_set_daily_km_limit(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(5);
        $payload = $this->bookingData($customer, $vehicle, $start, $end);
        $payload['km_limit_per_day'] = 200;
        $payload['terms_document'] = UploadedFile::fake()->createWithContent('booking-terms.txt', 'Booking terms and conditions.');

        $this->actingAs($user)
            ->post('/rentals', $payload)
            ->assertRedirect('/rentals');

        $rental = Rental::query()->firstOrFail();
        $this->assertSame('200.00', $rental->km_limit_per_day);
        $this->assertSame(1000.0, $rental->total_included_km);
        $this->assertSame('booking-terms.txt', $rental->terms_document_name);
        Storage::disk('local')->assertExists($rental->terms_document_path);

        $documentResponse = $this->get(route('rentals.terms-document', $rental));
        $documentResponse->assertOk();
        $this->assertStringContainsString('Booking terms and conditions.', $documentResponse->streamedContent());
        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertSee('200.00 km')
            ->assertSee('1,000.00 km for 5 days')
            ->assertSee('booking-terms.txt');

        $update = $this->bookingData($customer, $vehicle, $start, $end);
        $update['km_limit_per_day'] = '';
        $update['delete_terms_document'] = 1;
        $this->put('/rentals/'.$rental->id, $update)
            ->assertRedirect('/rentals');

        $rental->refresh();
        $this->assertNull($rental->km_limit_per_day);
        $this->assertNull($rental->terms_document_path);
    }

    public function test_rental_edit_cannot_reduce_security_deposit_below_amount_held(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $booking['security_deposit'] = 2000;
        $this->actingAs($user)->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'security_deposit',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 1500,
            'payment_method' => 'cash',
        ])->assertCreated();

        $this->from('/rentals/'.$rental->id.'/edit')
            ->put('/rentals/'.$rental->id, array_merge($booking, ['security_deposit' => 1000]))
            ->assertRedirect('/rentals/'.$rental->id.'/edit')
            ->assertSessionHasErrors('security_deposit');

        $this->assertSame('2000.00', $rental->fresh()->security_deposit);
    }

    public function test_overlapping_confirmed_rentals_are_rejected_but_later_booking_is_allowed(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(10)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(3);
        $this->actingAs($user)->post('/rentals', $this->bookingData($customer, $vehicle, $start, $end))->assertRedirect('/rentals');

        $overlapStart = $start->copy()->addDay();
        $overlapEnd = $overlapStart->copy()->addDays(2);
        $this->from('/rentals/create')
            ->post('/rentals', $this->bookingData($customer, $vehicle, $overlapStart, $overlapEnd))
            ->assertRedirect('/rentals/create')
            ->assertSessionHasErrors('vehicle_id');
        $this->assertDatabaseCount('rentals', 1);

        $laterStart = $end->copy()->addHour();
        $laterEnd = $laterStart->copy()->addDays(2);
        $this->post('/rentals', $this->bookingData($customer, $vehicle, $laterStart, $laterEnd))->assertRedirect('/rentals');
        $this->assertDatabaseCount('rentals', 2);
    }

    public function test_available_vehicle_lookup_excludes_booked_vehicles_for_selected_dates(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $baleno = Vehicle::create([
            'name' => 'Baleno',
            'registration_number' => 'BALENO-001',
            'make' => 'Maruti Suzuki',
            'model' => 'Baleno',
            'status' => 'available',
        ]);
        $availableVehicle = Vehicle::create([
            'name' => 'Swift',
            'registration_number' => 'SWIFT-001',
            'make' => 'Maruti Suzuki',
            'model' => 'Swift',
            'status' => 'available',
        ]);
        Gate::before(fn () => true);

        $start = now()->addDays(4)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        Rental::create([
            'rental_number' => 'RNT-AVAILABILITY-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $baleno->id,
            'rental_type' => 'daily',
            'starts_at' => $start,
            'expected_return_at' => $end,
            'rate' => 1000,
            'billable_units' => 2,
            'base_amount' => 2000,
            'total_amount' => 2000,
            'balance_amount' => 2000,
            'status' => 'confirmed',
        ]);

        $this->actingAs($user)
            ->getJson(route('rentals.vehicle-booked-dates', ['vehicle_id' => $baleno->id]))
            ->assertOk()
            ->assertJsonPath('booked_dates.0.from', $start->toDateString())
            ->assertJsonPath('booked_dates.0.to', $end->toDateString());
        $this->getJson(route('rentals.vehicle-booked-dates', [
            'vehicle_id' => $baleno->id,
            'ignore_rental_id' => Rental::query()->where('vehicle_id', $baleno->id)->value('id'),
        ]))
            ->assertOk()
            ->assertJsonCount(0, 'booked_dates');

            $availableVehicles = app(RentalBookingService::class)->availableVehicles(
                $start->format('Y-m-d H:i:s'),
                $end->format('Y-m-d H:i:s')
            );
            $this->assertFalse($availableVehicles->contains('id', $baleno->id));
            $this->assertTrue($availableVehicles->contains('id', $availableVehicle->id));

        $laterStart = $end->copy()->addHour();
        $laterEnd = $laterStart->copy()->addDays(2);
            $laterAvailableVehicles = app(RentalBookingService::class)->availableVehicles(
                $laterStart->format('Y-m-d H:i:s'),
                $laterEnd->format('Y-m-d H:i:s')
            );
            $this->assertTrue($laterAvailableVehicles->contains('id', $baleno->id));
    }

    public function test_customer_payments_update_balance_and_keep_refunds_in_the_ledger(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(5)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $booking['security_deposit'] = 2000;
        $this->actingAs($user)->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'rental',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 1000,
            'payment_method' => 'upi',
            'reference' => 'UPI-1000',
        ])->assertCreated()->assertJsonPath('success', true);

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'security_deposit',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 2000,
            'payment_method' => 'cash',
        ])->assertCreated();

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'refund',
            'category' => 'security_deposit',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 500,
            'payment_method' => 'bank_transfer',
        ])->assertCreated();

        $this->assertDatabaseCount('rental_payments', 3);
        $this->assertSame('1000.00', $rental->fresh()->advance_paid);
        $this->assertSame('1000.00', $rental->fresh()->balance_amount);
        $this->assertSame('500.00', RentalPayment::query()->where('category', 'security_deposit')->where('transaction_type', 'refund')->value('amount'));
        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertSee('Customer Payments & Ledger', false)
            ->assertSee('PAY-'.now()->year, false)
            ->assertSee('UPI-1000');
    }

    public function test_legacy_advance_is_preserved_when_customer_pays_security_and_balance(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $rental = Rental::create([
            'rental_number' => 'RNT-LEGACY-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => now()->addDay()->setTime(9, 0),
            'expected_return_at' => now()->addDays(3)->setTime(9, 0),
            'rate' => 1000,
            'billable_units' => 3,
            'base_amount' => 3000,
            'security_deposit' => 1500,
            'advance_paid' => 500,
            'total_amount' => 3000,
            'balance_amount' => 2500,
            'status' => 'confirmed',
        ]);

        $this->actingAs($user)->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'security_deposit',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 1500,
            'payment_method' => 'cash',
        ])->assertCreated();

        $this->assertSame('500.00', $rental->fresh()->advance_paid);
        $this->assertSame('2500.00', $rental->fresh()->balance_amount);
        $this->assertDatabaseHas('rental_payments', ['reference' => 'Opening booking advance', 'amount' => 500]);

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'rental',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 2500,
            'payment_method' => 'bank_transfer',
        ])->assertCreated();

        $this->assertSame('3000.00', $rental->fresh()->advance_paid);
        $this->assertSame('0.00', $rental->fresh()->balance_amount);
    }

    public function test_vehicle_status_tracks_confirmed_ongoing_and_completed_rental(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(2)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $booking = $this->bookingData($customer, $vehicle, $start, $end);
        $this->actingAs($user)->post('/rentals', $booking)->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $pickupAt = $start->copy();
        $this->post('/rentals/'.$rental->id.'/inspections/pickup', [
            'happened_at' => $pickupAt->format('Y-m-d H:i:s'),
            'location' => 'Airport',
            'odometer' => 50000,
            'fuel_level' => 90,
            'exterior_condition' => 'good',
            'interior_condition' => 'good',
            'accessories' => ['keys', 'jack'],
            'customer_acknowledged' => 1,
            'customer_signature_name' => 'Rental Customer',
            'photos' => [UploadedFile::fake()->image('pickup-condition.jpg')],
        ])
            ->assertRedirect('/rentals/'.$rental->id);
        $this->assertSame('rented', $vehicle->fresh()->status);

        $actualReturnAt = $end->copy()->addHours(26);
        $this->post('/rentals/'.$rental->id.'/inspections/return', [
            'happened_at' => $actualReturnAt->format('Y-m-d H:i:s'),
            'location' => 'City Centre',
            'odometer' => 50080,
            'fuel_level' => 55,
            'exterior_condition' => 'poor',
            'interior_condition' => 'good',
            'damage_notes' => 'New rear bumper scratch.',
            'accessories' => ['keys', 'jack'],
            'customer_acknowledged' => 1,
            'customer_signature_name' => 'Rental Customer',
            'vehicle_damaged' => 1,
            'photos' => [UploadedFile::fake()->image('return-damage.jpg')],
            'charges' => [
                ['charge_type' => 'damage', 'description' => 'Rear bumper repair', 'amount' => 1200],
                ['charge_type' => 'fuel', 'description' => 'Fuel refill', 'amount' => 300],
            ],
        ])->assertRedirect('/rentals/'.$rental->id);

        $rental->refresh();
        $this->assertSame('damaged', $vehicle->fresh()->status);
        $this->assertNotNull($rental->fresh()->completed_at);
        $this->assertSame(4, $rental->billable_units);
        $this->assertSame('6000.00', $rental->total_amount);
        $this->assertSame('500.00', $rental->charges()->where('charge_type', 'late_fee')->value('amount'));
        $this->assertDatabaseCount('rental_inspections', 2);
        $this->assertDatabaseCount('rental_charges', 3);

        $this->postJson('/rentals/'.$rental->id.'/payments', [
            'transaction_type' => 'payment',
            'category' => 'rental',
            'payment_date' => now()->format('Y-m-d H:i:s'),
            'amount' => 6000,
            'payment_method' => 'upi',
            'reference' => 'FINAL-SETTLEMENT',
        ])->assertCreated();
        $this->assertSame('0.00', $rental->fresh()->balance_amount);
        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertDontSee('Paid · Locked', false)
            ->assertSee('Edit Inspection');
        $this->from('/rentals/'.$rental->id)
            ->post('/rentals/'.$rental->id.'/inspections/return', [
                'happened_at' => $actualReturnAt->format('Y-m-d H:i:s'),
                'odometer' => 50080,
                'fuel_level' => 55,
                'exterior_condition' => 'poor',
                'interior_condition' => 'good',
                'damage_notes' => 'Updated after settlement.',
                'accessories' => ['keys', 'jack'],
                'customer_acknowledged' => 1,
                'customer_signature_name' => 'Rental Customer',
                'vehicle_damaged' => 1,
                'charges' => [
                    ['charge_type' => 'damage', 'description' => 'Rear bumper repair', 'amount' => 1200],
                    ['charge_type' => 'fuel', 'description' => 'Fuel refill', 'amount' => 300],
                ],
            ])
            ->assertRedirect('/rentals/'.$rental->id)
            ->assertSessionDoesntHaveErrors();
        $this->assertSame('Updated after settlement.', $rental->fresh()->inspections()->where('phase', 'return')->value('damage_notes'));
        $this->assertSame('0.00', $rental->fresh()->balance_amount);

        $photos = RentalInspectionPhoto::query()->get();
        $this->assertCount(2, $photos);
        foreach ($photos as $photo) {
            Storage::disk('local')->assertExists($photo->path);
        }
        $this->get(route('rentals.inspection-photos.show', [$rental, $photos->first()]))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');

        $this->get('/rentals/'.$rental->id)
            ->assertOk()
            ->assertSee('pickup-condition.jpg')
            ->assertSee('return-damage.jpg')
            ->assertSee('Rear bumper repair')
            ->assertSee('late day(s)');

        $this->assertDatabaseHas('rental_histories', [
            'rental_id' => $rental->id,
            'old_status' => 'ongoing',
            'new_status' => 'completed',
        ]);
    }

    public function test_return_inspection_cannot_be_recorded_before_pickup(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(3)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $this->actingAs($user)->post('/rentals', $this->bookingData($customer, $vehicle, $start, $end))->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->from('/rentals/'.$rental->id)
            ->post('/rentals/'.$rental->id.'/inspections/return', [
                'happened_at' => $end->format('Y-m-d H:i:s'),
                'location' => 'Garage',
                'odometer' => 50010,
                'fuel_level' => 70,
                'exterior_condition' => 'good',
                'interior_condition' => 'good',
            ])
            ->assertRedirect('/rentals/'.$rental->id)
            ->assertSessionHasErrors('phase');

        $this->assertDatabaseCount('rental_inspections', 0);
        $this->assertSame('confirmed', $rental->fresh()->status);
    }

    public function test_saved_inspections_can_be_edited_and_charge_types_cannot_repeat(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        Gate::before(fn () => true);

        $start = now()->addDays(3)->startOfDay()->addHours(9);
        $end = $start->copy()->addDays(2);
        $this->actingAs($user)->post('/rentals', $this->bookingData($customer, $vehicle, $start, $end))->assertRedirect('/rentals');
        $rental = Rental::query()->firstOrFail();

        $this->post('/rentals/'.$rental->id.'/inspections/pickup', [
            'happened_at' => $start->format('Y-m-d H:i:s'),
            'odometer' => 1000,
            'fuel_level' => 80,
            'exterior_condition' => 'good',
            'interior_condition' => 'good',
        ])->assertRedirect('/rentals/'.$rental->id);

        $this->get('/rentals/'.$rental->id.'?edit=pickup')
            ->assertOk()
            ->assertSee('Edit Pickup Inspection');

        $this->post('/rentals/'.$rental->id.'/inspections/pickup', [
            'happened_at' => $start->format('Y-m-d H:i:s'),
            'odometer' => 1010,
            'fuel_level' => 75,
            'exterior_condition' => 'fair',
            'interior_condition' => 'good',
        ])->assertRedirect('/rentals/'.$rental->id);
        $this->assertSame('1010.0', (string) $rental->fresh()->inspections()->where('phase', 'pickup')->value('odometer'));

        $this->post('/rentals/'.$rental->id.'/inspections/return', [
            'happened_at' => $end->format('Y-m-d H:i:s'),
            'odometer' => 1050,
            'fuel_level' => 70,
            'exterior_condition' => 'good',
            'interior_condition' => 'good',
            'charges' => [
                ['charge_type' => 'damage', 'description' => 'Scratch', 'amount' => 100],
            ],
        ])->assertRedirect('/rentals/'.$rental->id);

        $this->get('/rentals/'.$rental->id.'?edit=return')
            ->assertOk()
            ->assertSee('Edit Return Inspection');

        $this->from('/rentals/'.$rental->id.'?edit=return')
            ->post('/rentals/'.$rental->id.'/inspections/return', [
                'happened_at' => $end->format('Y-m-d H:i:s'),
                'odometer' => 990,
                'fuel_level' => 70,
                'exterior_condition' => 'good',
                'interior_condition' => 'good',
            ])
            ->assertRedirect('/rentals/'.$rental->id.'?edit=return')
            ->assertSessionHasErrors('odometer');

        $duplicateCharges = [
            ['charge_type' => 'damage', 'description' => 'Scratch one', 'amount' => 100],
            ['charge_type' => 'damage', 'description' => 'Scratch two', 'amount' => 200],
        ];
        $this->from('/rentals/'.$rental->id.'?edit=return')
            ->post('/rentals/'.$rental->id.'/inspections/return', [
                'happened_at' => $end->format('Y-m-d H:i:s'),
                'odometer' => 1050,
                'fuel_level' => 70,
                'exterior_condition' => 'good',
                'interior_condition' => 'good',
                'charges' => $duplicateCharges,
            ])
            ->assertRedirect('/rentals/'.$rental->id.'?edit=return')
            ->assertSessionHasErrors('charges');

        $this->post('/rentals/'.$rental->id.'/inspections/return', [
            'happened_at' => $end->format('Y-m-d H:i:s'),
            'odometer' => 1050,
            'fuel_level' => 70,
            'exterior_condition' => 'good',
            'interior_condition' => 'good',
            'charges' => [
                ['charge_type' => 'fuel', 'description' => 'Fuel refill', 'amount' => 200],
            ],
        ])->assertRedirect('/rentals/'.$rental->id);

        $this->assertSame('2200.00', $rental->fresh()->total_amount);
        $this->assertEquals(200.0, (float) $rental->fresh()->charges()->sum('amount'));
    }

    public function test_dashboard_kpis_use_current_rental_statuses_and_schedule_columns(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = $this->makeCustomer();
        $vehicle = $this->makeVehicle();
        $start = now()->startOfDay()->addHours(9);
        $return = now()->startOfDay()->addHours(18);
        Rental::create([
            'rental_number' => 'RNT-DASHBOARD-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => $start,
            'expected_return_at' => $return,
            'rate' => 1500,
            'billable_units' => 1,
            'base_amount' => 1500,
            'total_amount' => 1500,
            'balance_amount' => 1500,
            'status' => 'ongoing',
        ]);
        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/dashboard/analytics')->assertOk();
        $response->assertJsonPath('kpis.active_rentals', 1)
            ->assertJsonPath('kpis.today_pickup', 1)
            ->assertJsonPath('kpis.today_return', 1);
    }

    private function makeCustomer(): Customer
    {
        return Customer::create([
            'name' => 'Rental Customer',
            'email' => 'rental.customer@example.com',
            'phone' => '+15550009991',
            'status' => 'active',
        ]);
    }

    private function makeVehicle(): Vehicle
    {
        return Vehicle::create([
            'name' => 'Rental Test Sedan',
            'registration_number' => 'RENT-TEST-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'status' => 'available',
        ]);
    }

    private function bookingData(Customer $customer, Vehicle $vehicle, Carbon $start, Carbon $end): array
    {
        return [
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => $start->format('Y-m-d H:i:s'),
            'expected_return_at' => $end->format('Y-m-d H:i:s'),
            'pickup_location' => 'Airport',
            'dropoff_location' => 'City Centre',
            'rate' => 1000,
            'discount' => 0,
            'additional_charges' => 0,
            'tax_amount' => 0,
            'security_deposit' => 0,
            'late_fee_per_day' => 250,
            'advance_paid' => 0,
            'status' => 'confirmed',
            'terms' => 'Standard rental terms.',
        ];
    }
}
