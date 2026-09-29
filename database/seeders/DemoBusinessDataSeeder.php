<?php

namespace Database\Seeders;

use App\Models\Agreement;
use App\Models\AgreementDocument;
use App\Models\AgreementHistory;
use App\Models\AgreementPayment;
use App\Models\CrmNotification;
use App\Models\CrmSetting;
use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\CustomerHistory;
use App\Models\Owner;
use App\Models\OwnerImage;
use App\Models\Permission;
use App\Models\Rental;
use App\Models\RentalCharge;
use App\Models\RentalHistory;
use App\Models\RentalInspection;
use App\Models\RentalInspectionPhoto;
use App\Models\RentalPayment;
use App\Models\Role;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleDocument;
use App\Models\VehicleImage;
use App\Models\VehicleMaintenance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoBusinessDataSeeder extends Seeder
{
    private const ROLE_PERMISSIONS = [
        'fleet-manager' => ['owners.view', 'owners.create', 'owners.edit', 'vehicles.view', 'vehicles.create', 'vehicles.edit', 'agreements.view', 'agreement-bills.view'],
        'rental-manager' => ['rentals.view', 'rentals.create', 'rentals.edit', 'rentals.delete', 'rentals.payments', 'customers.view', 'vehicles.view'],
        'rental-agent' => ['rentals.view', 'rentals.create', 'customers.view', 'vehicles.view'],
        'customer-manager' => ['customers.view', 'customers.create', 'customers.edit', 'customers.delete', 'rentals.view'],
        'accountant' => ['reports.view', 'rentals.view', 'rentals.payments', 'agreements.view', 'agreement-bills.view'],
        'maintenance-manager' => ['vehicles.view', 'vehicles.edit', 'vehicles.maintenance'],
        'viewer' => ['dashboard.view', 'owners.view', 'vehicles.view', 'agreements.view', 'agreement-bills.view', 'rentals.view', 'customers.view', 'reports.view'],
        'operations-manager' => ['dashboard.view', 'owners.view', 'vehicles.view', 'agreements.view', 'agreement-bills.view', 'rentals.view', 'rentals.create', 'rentals.edit', 'customers.view', 'customers.create', 'reports.view'],
    ];

    public function run(): void
    {
        $this->ensureDemoRoles();
        $admin = User::query()->where('email', 'admin@carrentalcrm.com')->firstOrFail();
        $users = $this->seedUsers($admin);
        $owners = Owner::query()->whereIn('owner_series', collect(range(1, 10))->map(fn ($number) => sprintf('OWN-DEMO-%03d', $number))->all())->orderBy('owner_series')->get()->values();
        $vehicles = Vehicle::query()->whereIn('registration_number', collect(range(1, 10))->map(fn ($number) => sprintf('DEMO-CAR-%03d', $number))->all())->orderBy('registration_number')->get()->values();
        $agreements = Agreement::query()->whereIn('agreement_series', collect(range(1, 10))->map(fn ($number) => sprintf('AGR-DEMO-%03d', $number))->all())->orderBy('agreement_series')->get()->values();
        $customers = $this->seedCustomers();

        $this->seedOwnerImages($owners);
        $this->seedVehiclesAndDocuments($vehicles, $owners);
        $this->seedAgreements($agreements, $owners, $vehicles, $admin);
        $this->seedRentals($customers, $vehicles, $users, $admin);
        $this->seedMaintenance($vehicles, $admin);
        $this->seedNotifications($users, $admin);
        $this->seedSettings();
    }

    private function ensureDemoRoles(): void
    {
        foreach (self::ROLE_PERMISSIONS as $slug => $permissionSlugs) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => ucwords(str_replace('-', ' ', $slug)), 'description' => 'Demo role for CRM workflow testing.', 'status' => 'active']
            );
            $role->permissions()->sync(Permission::query()->whereIn('slug', $permissionSlugs)->where('status', 'active')->pluck('id')->all());
        }
    }

    private function seedUsers(User $admin): array
    {
        $users = collect([$admin]);
        $roles = Role::query()->whereIn('slug', array_keys(self::ROLE_PERMISSIONS))->orderBy('id')->get();

        for ($number = 1; $number <= 9; $number++) {
            $user = User::query()->updateOrCreate(
                ['email' => sprintf('demo.user.%02d@example.test', $number)],
                ['name' => sprintf('Demo Staff %02d', $number), 'password' => 'DemoUser@12345', 'status' => 'active']
            );
            $role = $roles[($number - 1) % $roles->count()];
            $user->roles()->sync([$role->id]);
            $users->push($user);
        }

        return $users->values()->all();
    }

    private function seedCustomers(): array
    {
        $customers = [];
        for ($number = 1; $number <= 10; $number++) {
            $customer = Customer::query()->updateOrCreate(
                ['email' => sprintf('demo.customer.%02d@example.test', $number)],
                [
                    'name' => sprintf('Demo Customer %02d', $number),
                    'phone' => sprintf('+97155000%04d', $number),
                    'date_of_birth' => Carbon::now()->subYears(25 + $number)->toDateString(),
                    'address' => sprintf('%d Demo Street', 100 + $number),
                    'city' => 'Dubai',
                    'state' => 'Dubai',
                    'country' => 'United Arab Emirates',
                    'pin_code' => sprintf('%05d', 20000 + $number),
                    'emergency_contact_name' => sprintf('Emergency Contact %02d', $number),
                    'emergency_contact_phone' => sprintf('+97156000%04d', $number),
                    'license_number' => sprintf('DEMO-LIC-%06d', $number),
                    'license_issued_at' => Carbon::now()->subYears(2)->toDateString(),
                    'license_expires_at' => Carbon::now()->addYears(2)->toDateString(),
                    'status' => $number === 10 ? 'blocked' : 'active',
                    'restriction_reason' => $number === 10 ? 'Demo restricted customer.' : null,
                    'notes' => 'Seeded demo customer record.',
                ]
            );
            $customers[] = $customer;

            $path = sprintf('customers/%d/documents/demo-license-%02d.pdf', $customer->id, $number);
            $this->putPrivateFile($path, $this->demoPdf($number));
            CustomerDocument::query()->updateOrCreate(
                ['customer_id' => $customer->id, 'document_type' => 'identity_kyc'],
                ['path' => $path, 'original_name' => sprintf('demo-license-%02d.pdf', $number), 'mime_type' => 'application/pdf', 'file_size' => strlen($this->demoPdf($number))]
            );
            CustomerHistory::query()->firstOrCreate(
                ['customer_id' => $customer->id, 'event_type' => 'created'],
                ['user_id' => null, 'new_status' => $customer->status, 'message' => 'Demo customer created by seeder.', 'metadata' => ['demo' => true]]
            );
        }

        return $customers;
    }

    private function seedOwnerImages($owners): void
    {
        foreach ($owners as $index => $owner) {
            $number = $index + 1;
            $path = sprintf('owners/%d/demo-owner-%02d.png', $owner->id, $number);
            Storage::disk('public')->put($path, $this->demoPng());
            OwnerImage::query()->firstOrCreate(
                ['owner_id' => $owner->id, 'path' => $path],
                ['original_name' => sprintf('demo-owner-%02d.png', $number)]
            );
        }
    }

    private function seedVehiclesAndDocuments($vehicles, $owners): void
    {
        foreach ($vehicles as $index => $vehicle) {
            $number = $index + 1;
            $imagePath = sprintf('vehicles/%d/demo-vehicle-%02d.png', $vehicle->id, $number);
            Storage::disk('public')->put($imagePath, $this->demoPng());
            VehicleImage::query()->firstOrCreate(
                ['vehicle_id' => $vehicle->id, 'path' => $imagePath],
                ['original_name' => sprintf('demo-vehicle-%02d.png', $number)]
            );

            $documentPath = sprintf('vehicles/%d/documents/demo-insurance-%02d.pdf', $vehicle->id, $number);
            $pdf = $this->demoPdf($number);
            $this->putPrivateFile($documentPath, $pdf);
            VehicleDocument::query()->updateOrCreate(
                ['vehicle_id' => $vehicle->id, 'document_type' => 'insurance'],
                ['path' => $documentPath, 'original_name' => sprintf('demo-insurance-%02d.pdf', $number), 'mime_type' => 'application/pdf', 'file_size' => strlen($pdf), 'expiry_date' => Carbon::now()->addMonths(6)->toDateString()]
            );
        }
    }

    private function seedAgreements($agreements, $owners, $vehicles, User $admin): void
    {
        foreach ($agreements as $index => $agreement) {
            $number = $index + 1;
            AgreementHistory::query()->firstOrCreate(
                ['agreement_id' => $agreement->id, 'event_type' => 'created'],
                ['user_id' => $admin->id, 'new_status' => $agreement->status, 'message' => 'Demo agreement created by seeder.', 'metadata' => ['demo' => true]]
            );
            AgreementPayment::query()->firstOrCreate(
                ['agreement_id' => $agreement->id, 'reference' => sprintf('DEMO-OWNER-PAY-%02d', $number)],
                ['payment_date' => Carbon::now()->subDays($number)->toDateString(), 'amount' => (float) $agreement->monthly_rent, 'status' => $number % 3 === 0 ? 'pending' : 'paid', 'notes' => 'Demo monthly owner payout.']
            );
            $path = sprintf('agreements/%d/demo-agreement-%02d.pdf', $agreement->id, $number);
            $pdf = $this->demoPdf($number);
            $this->putPrivateFile($path, $pdf);
            AgreementDocument::query()->firstOrCreate(
                ['agreement_id' => $agreement->id, 'document_path' => $path],
                ['document_name' => sprintf('demo-agreement-%02d.pdf', $number), 'mime_type' => 'application/pdf', 'file_size' => strlen($pdf)]
            );
        }
    }

    private function seedRentals(array $customers, $vehicles, array $users, User $admin): void
    {
        $statuses = ['completed', 'confirmed', 'completed', 'ongoing', 'completed', 'overdue', 'draft', 'completed', 'confirmed', 'completed'];
        foreach ($statuses as $index => $status) {
            $number = $index + 1;
            $vehicle = $vehicles[$index];
            $customer = $customers[$index];
            $start = match ($status) {
                'completed' => Carbon::now()->subDays(20 + $number)->setTime(9, 0),
                'ongoing', 'extended' => Carbon::now()->subDays(2 + ($number % 3))->setTime(9, 0),
                'overdue' => Carbon::now()->subDays(10)->setTime(9, 0),
                'cancelled', 'draft' => Carbon::now()->addDays(10 + $number)->setTime(9, 0),
                default => Carbon::now()->addDays(4 + $number)->setTime(9, 0),
            };
            $expectedReturn = $start->copy()->addDays(2);
            if ($status === 'overdue') $expectedReturn = Carbon::now()->subDays(2)->setTime(9, 0);
            $actualReturn = $status === 'completed' ? $expectedReturn->copy() : null;
            $invoiceNumber = sprintf('INV-%s-%05d', now()->year, 10000 + $number);

            $rental = Rental::query()->updateOrCreate(
                ['rental_number' => sprintf('RNT-DEMO-%s-%04d', now()->year, $number)],
                [
                    'invoice_number' => $invoiceNumber,
                    'customer_id' => $customer->id,
                    'vehicle_id' => $vehicle->id,
                    'rental_type' => 'daily',
                    'starts_at' => $start,
                    'expected_return_at' => $expectedReturn,
                    'actual_return_at' => $actualReturn,
                    'completed_at' => $actualReturn,
                    'pickup_location' => 'Dubai Airport',
                    'dropoff_location' => 'Downtown Dubai',
                    'rate' => 1000,
                    'billable_units' => 2,
                    'base_amount' => 2000,
                    'discount' => 0,
                    'additional_charges' => 100,
                    'tax_amount' => 0,
                    'security_deposit' => 1500,
                    'late_fee_per_day' => 250,
                    'advance_paid' => 500,
                    'total_amount' => 2100,
                    'balance_amount' => 1600,
                    'status' => $status,
                    'terms' => 'Demo rental terms.',
                    'notes' => 'Seeded demo rental.',
                ]
            );
            RentalHistory::query()->firstOrCreate(
                ['rental_id' => $rental->id, 'event_type' => 'created'],
                ['user_id' => $admin->id, 'new_status' => $status, 'message' => 'Demo rental created by seeder.', 'metadata' => ['demo' => true]]
            );
            $paymentNumber = sprintf('PAY-%s-%05d', now()->year, 20000 + $number);
            RentalPayment::query()->updateOrCreate(
                ['payment_number' => $paymentNumber],
                ['rental_id' => $rental->id, 'user_id' => $admin->id, 'transaction_type' => 'payment', 'category' => 'rental', 'payment_date' => $start->copy()->subDay(), 'amount' => 500, 'payment_method' => 'upi', 'reference' => sprintf('DEMO-ADV-%02d', $number), 'notes' => 'Demo booking advance.', 'status' => 'posted']
            );

            $pickup = RentalInspection::query()->updateOrCreate(
                ['rental_id' => $rental->id, 'phase' => 'pickup'],
                ['happened_at' => $start, 'location' => $rental->pickup_location, 'odometer' => 10000 + ($number * 100), 'fuel_level' => 90, 'exterior_condition' => 'good', 'interior_condition' => 'good', 'damage_notes' => null, 'accessories' => ['keys', 'spare_tire'], 'customer_acknowledged' => true, 'customer_signature_name' => $customer->name, 'vehicle_damaged' => false]
            );
            $this->seedInspectionPhoto($pickup, $number, 'pickup');

            if ($status === 'completed') {
                $returnInspection = RentalInspection::query()->updateOrCreate(
                    ['rental_id' => $rental->id, 'phase' => 'return'],
                    ['happened_at' => $actualReturn, 'location' => $rental->dropoff_location, 'odometer' => 10000 + ($number * 100) + 120, 'fuel_level' => 70, 'exterior_condition' => 'good', 'interior_condition' => 'good', 'damage_notes' => null, 'accessories' => ['keys', 'spare_tire'], 'customer_acknowledged' => true, 'customer_signature_name' => $customer->name, 'vehicle_damaged' => false]
                );
                $this->seedInspectionPhoto($returnInspection, $number, 'return');
            }

            RentalCharge::query()->firstOrCreate(
                ['rental_id' => $rental->id, 'charge_type' => 'other', 'description' => sprintf('Demo extra charge %02d', $number)],
                ['rental_inspection_id' => $status === 'completed' ? $rental->inspections()->where('phase', 'return')->value('id') : null, 'amount' => 100]
            );
        }
    }

    private function seedInspectionPhoto(RentalInspection $inspection, int $number, string $phase): void
    {
        $path = sprintf('rentals/%d/inspections/%s/demo-%s-%02d.png', $inspection->rental_id, $phase, $phase, $number);
        $this->putPrivateFile($path, $this->demoPng());
        RentalInspectionPhoto::query()->firstOrCreate(
            ['rental_inspection_id' => $inspection->id, 'path' => $path],
            ['original_name' => sprintf('demo-%s-%02d.png', $phase, $number), 'mime_type' => 'image/png', 'file_size' => strlen($this->demoPng())]
        );
    }

    private function seedMaintenance($vehicles, User $admin): void
    {
        foreach ($vehicles as $index => $vehicle) {
            $number = $index + 1;
            $status = $number === 10 ? 'ongoing' : 'completed';
            VehicleMaintenance::query()->updateOrCreate(
                ['vehicle_id' => $vehicle->id, 'service_type' => sprintf('Demo service %02d', $number)],
                ['user_id' => $admin->id, 'description' => 'Routine inspection and service.', 'service_date' => Carbon::now()->subDays(30 + $number)->toDateString(), 'next_due_date' => Carbon::now()->addDays(15 + $number)->toDateString(), 'vendor' => sprintf('Demo Garage %02d', $number), 'cost' => 450 + ($number * 25), 'downtime_days' => $number % 3, 'status' => $status]
            );
            if ($number === 10) $vehicle->update(['status' => 'maintenance']);
        }
    }

    private function seedNotifications(array $users, User $admin): void
    {
        foreach (array_slice($users, 0, 10) as $index => $user) {
            $number = $index + 1;
            CrmNotification::query()->firstOrCreate(
                ['user_id' => $user->id, 'dedupe_key' => sprintf('demo-notification-%02d', $number)],
                ['type' => 'demo', 'title' => sprintf('Demo reminder %02d', $number), 'message' => 'Seeded sample notification.', 'link' => route('dashboard'), 'read_at' => $number % 2 === 0 ? now() : null]
            );
        }
    }

    private function seedSettings(): void
    {
        foreach (\App\Services\CrmSettingsService::DEFAULTS as $key => $value) {
            CrmSetting::query()->firstOrCreate(['key' => $key], ['value' => (string) $value, 'type' => is_numeric($value) ? 'number' : 'text']);
        }
    }

    public function repairDemoAgreementPdfs(): int
    {
        $documents = AgreementDocument::query()
            ->where('document_name', 'like', 'demo-agreement-%.pdf')
            ->get();

        foreach ($documents as $document) {
            if (preg_match('/demo-agreement-(\d+)\.pdf$/', $document->document_name, $matches) !== 1) {
                continue;
            }

            $pdf = $this->demoPdf((int) $matches[1]);
            $this->putPrivateFile($document->document_path, $pdf);
            $document->update(['file_size' => strlen($pdf)]);
        }

        return $documents->count();
    }

    private function putPrivateFile(string $path, string $contents): void
    {
        Storage::disk('local')->put($path, $contents);
    }

    public function demoPdf(int $number): string
    {
        $content = "BT /F1 18 Tf 50 780 Td (Demo CRM document {$number}) Tj ET\n";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /ProcSet [/PDF /Text] /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
            '<< /Length '.strlen($content)." >>\nstream\n{$content}endstream",
        ];

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF\n";
    }

    private function demoPng(): string
    {
        return base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/S9sAAAAASUVORK5CYII=');
    }
}
