<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\AgreementPayment;
use App\Models\Customer;
use App\Models\CrmSetting;
use App\Models\Owner;
use App\Models\Rental;
use App\Models\RentalPayment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleMaintenance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ReportManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_filter_and_export_operational_and_financial_data(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create(['name' => 'Report Owner']);
        $customer = Customer::create(['name' => 'Report Customer', 'phone' => '9999999999', 'status' => 'active']);
        $vehicle = Vehicle::create(['owner_id' => $owner->id, 'name' => 'Report Sedan', 'registration_number' => 'REPORT-001', 'status' => 'available']);
        $rental = Rental::create([
            'rental_number' => 'RNT-REPORT-001', 'customer_id' => $customer->id, 'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily', 'starts_at' => '2026-09-27 09:00:00', 'expected_return_at' => '2026-09-29 09:00:00',
            'rate' => 1000, 'billable_units' => 2, 'base_amount' => 2000, 'total_amount' => 2000, 'balance_amount' => 1000, 'advance_paid' => 1000, 'status' => 'confirmed',
        ]);
        RentalPayment::create(['rental_id' => $rental->id, 'user_id' => $user->id, 'payment_number' => 'PAY-REPORT-001', 'transaction_type' => 'payment', 'category' => 'rental', 'payment_date' => '2026-09-27', 'amount' => 1000, 'payment_method' => 'cash', 'status' => 'posted']);
        VehicleMaintenance::create(['vehicle_id' => $vehicle->id, 'user_id' => $user->id, 'service_type' => 'Oil service', 'service_date' => '2026-09-27', 'cost' => 3500, 'downtime_days' => 1, 'status' => 'completed']);
        $agreement = Agreement::create(['owner_id' => $owner->id, 'agreement_series' => 'AGR-REPORT-001', 'start_date' => '2026-09-01', 'end_date' => '2027-09-01', 'monthly_rent' => 20000, 'status' => 'active']);
        AgreementPayment::create(['agreement_id' => $agreement->id, 'payment_date' => '2026-09-27', 'amount' => 20000, 'status' => 'paid', 'reference' => 'PAYOUT-REPORT-001']);
        Gate::before(fn () => true);

        $this->actingAs($user)->get('/reports?type=rentals&date_from=2026-09-01&date_to=2026-09-30')->assertOk()->assertSee('RNT-REPORT-001')->assertSee('2026-09-27 09:00')->assertSee('₹2000.00')->assertSee('data-flatpickr', false)->assertSee('data-date-format="Y-m-d"', false);
        $this->get('/reports?type=payments')->assertOk()->assertSee('PAY-REPORT-001');
        $this->get('/reports/export?type=payments')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->get('/reports?type=maintenance')->assertOk()->assertSee('Oil service')->assertSee('REPORT-001');
        $this->get('/reports?type=owner_payouts&status=paid')->assertOk()->assertSee('PAYOUT-REPORT-001')->assertSee('Report Owner');
    }

    public function test_report_and_shared_layout_use_updated_crm_settings(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create();
        $customer = Customer::create(['name' => 'Settings Report Customer', 'phone' => '9999999998', 'status' => 'active']);
        $vehicle = Vehicle::create(['owner_id' => $owner->id, 'name' => 'Settings Sedan', 'registration_number' => 'SETTINGS-001', 'status' => 'available']);
        $rental = Rental::create([
            'rental_number' => 'RNT-SETTINGS-001', 'customer_id' => $customer->id, 'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily', 'starts_at' => '2026-09-27 09:00:00', 'expected_return_at' => '2026-09-29 09:00:00',
            'rate' => 1000, 'billable_units' => 2, 'base_amount' => 2000, 'total_amount' => 2000, 'balance_amount' => 1000, 'advance_paid' => 1000, 'status' => 'confirmed',
        ]);
        CrmSetting::updateOrCreate(['key' => 'date_format'], ['value' => 'd/m/Y', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'time_format'], ['value' => 'h:i A', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'currency'], ['value' => 'USD', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'company_name'], ['value' => 'Fleet Demo', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'contact_phone'], ['value' => '555-0100', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'contact_email'], ['value' => 'hello@fleet.test', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'contact_address'], ['value' => 'Main Street', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'logo_path'], ['value' => 'branding/logo.webp', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'favicon_path'], ['value' => 'branding/favicon.webp', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'primary_color'], ['value' => '#123456', 'type' => 'text']);
        CrmSetting::updateOrCreate(['key' => 'secondary_color'], ['value' => '#654321', 'type' => 'text']);
        Gate::before(fn () => true);

        $this->actingAs($user)->get('/reports?type=rentals')
            ->assertOk()
            ->assertSee('27/09/2026 09:00 AM')
            ->assertSee('$2000.00')
            ->assertSee('Fleet Demo')
            ->assertSee('Reports &amp; Exports | Fleet Demo', false)
            ->assertSee('Main Street')
            ->assertSee('555-0100')
            ->assertSee('hello@fleet.test')
            ->assertSee('storage/branding/logo.webp')
            ->assertSee('storage/branding/favicon.webp')
            ->assertSee('data-crm-date-format="d/m/Y"', false)
            ->assertSee('data-crm-time-format="h:i A"', false)
            ->assertSee('--crm-primary: #123456', false)
            ->assertSee('--crm-secondary: #654321', false);

        $this->get('/rentals/'.$rental->id.'/invoice')
            ->assertOk()
            ->assertSee('storage/branding/logo.webp')
            ->assertSee('Amount ($)')
            ->assertSee('$2,000.00');
    }

    public function test_entity_reports_filter_records_and_export_csv_and_excel_with_photos(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create([
            'name' => 'Filtered Owner',
            'city' => 'Delhi',
            'status' => 'active',
        ]);
        $owner->images()->create([
            'path' => 'owners/owner-report.jpg',
            'original_name' => 'owner-report.jpg',
        ]);
        $customer = Customer::create([
            'name' => 'Filtered Customer',
            'profile_photo_path' => 'customers/customer-report.jpg',
            'phone' => '9999999997',
            'city' => 'Delhi',
            'license_number' => 'DL-REPORT-1',
            'emergency_contact_name' => 'Customer Emergency Contact',
            'status' => 'active',
        ]);
        Customer::create([
            'name' => 'Other Customer',
            'phone' => '9999999996',
            'city' => 'Mumbai',
            'status' => 'inactive',
        ]);
        $vehicle = Vehicle::create([
            'owner_id' => $owner->id,
            'name' => 'Filtered Sedan',
            'registration_number' => 'FILTERED-001',
            'make' => 'Honda',
            'model' => 'City',
            'status' => 'available',
        ]);
        $rental = Rental::create([
            'rental_number' => 'RNT-FILTERED-001',
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'rental_type' => 'daily',
            'starts_at' => '2026-09-27 09:00:00',
            'expected_return_at' => '2026-09-29 09:00:00',
            'rate' => 1000,
            'billable_units' => 2,
            'base_amount' => 2000,
            'total_amount' => 2000,
            'balance_amount' => 1000,
            'advance_paid' => 1000,
            'status' => 'confirmed',
        ]);
        RentalPayment::create([
            'rental_id' => $rental->id,
            'user_id' => $user->id,
            'payment_number' => 'PAY-CUSTOMER-REPORT-ONLY',
            'transaction_type' => 'payment',
            'category' => 'rental',
            'payment_date' => '2026-09-27',
            'amount' => 1000,
            'payment_method' => 'cash',
            'status' => 'posted',
        ]);
        Gate::before(fn () => true);

        $this->actingAs($user)->get('/reports?type=customers&city=Delhi')
            ->assertOk()
            ->assertSee('Filtered Customer')
            ->assertSee('Customer Emergency Contact')
            ->assertSee('Customer Details Report')
            ->assertDontSee('Other Customer')
            ->assertDontSee('PAY-CUSTOMER-REPORT-ONLY')
            ->assertSee('storage/customers/customer-report.jpg');
        $this->get('/reports?type=owners&city=Delhi')
            ->assertOk()
            ->assertSee('Filtered Owner')
            ->assertSee('storage/owners/owner-report.jpg');
        $this->get('/reports?type=vehicles&make=Honda')
            ->assertOk()
            ->assertSee('FILTERED-001')
            ->assertDontSee('<th>Image</th>', false);
        $this->get('/reports?type=bookings&rental_number=RNT-FILTERED')
            ->assertOk()
            ->assertSee('RNT-FILTERED-001');

        $csv = $this->get('/reports/export?type=customers&city=Delhi&format=csv');
        $csv->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('Filtered Customer', $csv->streamedContent());
        $this->assertStringContainsString('Customer Emergency Contact', $csv->streamedContent());
        $this->assertStringNotContainsString('Other Customer', $csv->streamedContent());
        $this->assertStringNotContainsString('PAY-CUSTOMER-REPORT-ONLY', $csv->streamedContent());
        $this->assertStringNotContainsString('Payment,', $csv->streamedContent());

        $excel = $this->get('/reports/export?type=customers&city=Delhi&format=excel');
        $excel->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertHeader('content-disposition');
        $this->assertStringContainsString('.xlsx', $excel->headers->get('content-disposition'));

        $archive = new \ZipArchive();
        $this->assertSame(true, $archive->open($excel->baseResponse->getFile()->getPathname()));
        $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');
        $this->assertIsString($worksheet);
        $this->assertStringContainsString('Customer Details Report', $worksheet);
        $this->assertStringContainsString('Customer Emergency Contact', $worksheet);
        $this->assertStringNotContainsString('PAY-CUSTOMER-REPORT-ONLY', $worksheet);
        $this->assertStringNotContainsString('Payment', $worksheet);
        $archive->close();
    }
}
