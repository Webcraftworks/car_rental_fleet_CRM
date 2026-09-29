<?php

namespace Tests\Feature;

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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_ten_linked_demo_records_per_business_table(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->seed();

        foreach ([User::class, Owner::class, Vehicle::class, Agreement::class, Customer::class, Rental::class, RentalPayment::class, AgreementPayment::class, AgreementHistory::class, CustomerDocument::class, CustomerHistory::class, RentalHistory::class, RentalCharge::class, VehicleMaintenance::class, VehicleDocument::class, VehicleImage::class, OwnerImage::class, AgreementDocument::class, CrmNotification::class] as $model) {
            $this->assertSame(10, $model::query()->count(), class_basename($model).' row count');
        }

        $this->assertSame(10, RentalInspection::query()->where('phase', 'pickup')->count());
        $this->assertSame(5, RentalInspection::query()->where('phase', 'return')->count());
        $this->assertSame(15, RentalInspectionPhoto::query()->count());
        $this->assertGreaterThanOrEqual(10, Role::query()->count());
        $this->assertGreaterThanOrEqual(10, Permission::query()->count());
        $this->assertGreaterThanOrEqual(10, CrmSetting::query()->count());
        $this->assertGreaterThanOrEqual(10, DB::table('role_user')->count());
        $this->assertGreaterThanOrEqual(10, DB::table('permission_role')->count());
        $this->assertDatabaseHas('users', ['email' => 'admin@carrentalcrm.com']);
        $this->assertDatabaseHas('roles', ['slug' => 'super-admin']);

        foreach (AgreementDocument::query()->get() as $demoAgreement) {
            $pdf = Storage::disk('local')->get($demoAgreement->document_path);
            $this->assertStringStartsWith('%PDF-1.4', $pdf);
            $this->assertMatchesRegularExpression('/startxref\n\d+\n%%EOF/', $pdf);
            preg_match('/startxref\n(\d+)\n%%EOF/', $pdf, $xrefMatch);
            $this->assertSame('xref', substr($pdf, (int) $xrefMatch[1], 4));
        }
    }
}
