<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleDocument;
use App\Models\VehicleImage;
use App\Models\VehicleMaintenance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class VehicleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_vehicle_page_and_list_endpoint_follow_the_users_list_contract(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create(['name' => 'Fleet Owner']);
        Vehicle::create([
            'owner_id' => $owner->id,
            'name' => 'Toyota Camry',
            'registration_number' => 'FLEET-LIST-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'status' => 'available',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/vehicles')
            ->assertOk()
            ->assertSee('Vehicles')
            ->assertSee('Delete Vehicle? / गाड़ी हटाएँ?', false)
            ->assertDontSee('deleteVehicleModal', false)
            ->assertSee($owner->name.' ('.$owner->owner_series.')');

        $response = $this->getJson('/vehicles/list?owner_id='.$owner->id)
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'html',
                'pagination',
                'meta',
            ]);

        $response->assertJsonPath('meta.total', 1);
        $this->assertStringContainsString('Toyota Camry', $response->json('html'));
        $this->assertStringContainsString('Fleet Owner', $response->json('html'));
        $this->assertStringContainsString('data-current-status="available"', $response->json('html'));
    }

    public function test_vehicle_maintenance_tracks_cost_document_and_rental_blocking(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create();
        $vehicle = Vehicle::create([
            'owner_id' => $owner->id,
            'name' => 'Maintenance Sedan',
            'registration_number' => 'FLEET-MAINT-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'status' => 'available',
        ]);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/vehicles/'.$vehicle->id.'/maintenance', [
                'service_type' => 'Full service',
                'description' => 'Oil and brake inspection',
                'service_date' => '2026-09-27',
                'next_due_date' => '2027-03-27',
                'vendor' => 'City Garage',
                'cost' => 4500,
                'downtime_days' => 2,
                'status' => 'ongoing',
                'document' => UploadedFile::fake()->create('service-invoice.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect('/vehicles/'.$vehicle->id);

        $maintenance = VehicleMaintenance::query()->firstOrFail();
        $this->assertSame('maintenance', $vehicle->fresh()->status);
        $this->assertSame('4500.00', $maintenance->cost);
        Storage::disk('local')->assertExists($maintenance->document_path);
        $this->get(route('vehicles.maintenance.document', [$vehicle, $maintenance]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertSee('Maintenance & Vehicle Expenses', false)
            ->assertSee('City Garage')
            ->assertSee('service-invoice.pdf');

        $this->put('/vehicles/'.$vehicle->id.'/maintenance/'.$maintenance->id, [
            'service_type' => 'Full service',
            'service_date' => '2026-09-27',
            'cost' => 4500,
            'downtime_days' => 2,
            'status' => 'completed',
        ])->assertRedirect('/vehicles/'.$vehicle->id);
        $this->assertSame('available', $vehicle->fresh()->status);

        $this->deleteJson('/vehicles/'.$vehicle->id.'/maintenance/'.$maintenance->id)
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertSoftDeleted('vehicle_maintenances', ['id' => $maintenance->id]);
    }

    public function test_multiple_vehicle_images_can_be_uploaded_and_viewed(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create();
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/vehicles', [
                'owner_id' => $owner->id,
                'registration_number' => 'FLEET-IMAGES-001',
                'make' => 'Toyota',
                'model' => 'Camry',
                'images' => [
                    UploadedFile::fake()->image('front.jpg'),
                    UploadedFile::fake()->image('side.png'),
                ],
            ])
            ->assertRedirect('/vehicles');

        $vehicle = Vehicle::query()->where('registration_number', 'FLEET-IMAGES-001')->firstOrFail();
        $images = VehicleImage::query()->where('vehicle_id', $vehicle->id)->get();

        $this->assertCount(2, $images);
        foreach ($images as $image) {
            Storage::disk('public')->assertExists($image->path);
        }

        $this->actingAs($user)
            ->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertSee('data-vehicle-image-gallery', false)
            ->assertSee('front.jpg')
            ->assertSee('side.png');

        URL::forceRootUrl('http://fleet.test');
        $editResponse = $this->actingAs($user)
            ->get('/vehicles/'.$vehicle->id.'/edit')
            ->assertOk()
            ->assertSee('front.jpg')
            ->assertSee('side.png');
        URL::forceRootUrl(null);

        $editResponse->assertSee('src="http://fleet.test/storage/'.$images->first()->path.'"', false);

        $this->put('/vehicles/'.$vehicle->id, [
            'owner_id' => $owner->id,
            'registration_number' => 'FLEET-IMAGES-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'delete_images' => [$images->first()->id],
            'images' => [UploadedFile::fake()->image('replacement.jpg')],
        ])->assertRedirect('/vehicles');

        $this->assertDatabaseCount('vehicle_images', 2);
        $this->assertDatabaseMissing('vehicle_images', ['id' => $images->first()->id]);
        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertDontSee('front.jpg')
            ->assertSee('side.png')
            ->assertSee('replacement.jpg');
    }

    public function test_vehicle_documents_are_stored_privately_and_opened_from_vehicle_pages(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create();
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/vehicles', [
                'owner_id' => $owner->id,
                'registration_number' => 'FLEET-DOCUMENTS-001',
                'make' => 'Toyota',
                'model' => 'Camry',
                'documents' => [
                    [
                        'document_type' => 'insurance',
                        'expiry_date' => '2027-09-26',
                        'file' => UploadedFile::fake()->create('insurance.pdf', 100, 'application/pdf'),
                    ],
                    [
                        'document_type' => 'registration_certificate',
                        'file' => UploadedFile::fake()->image('registration.jpg'),
                    ],
                ],
            ])
            ->assertRedirect('/vehicles');

        $vehicle = Vehicle::query()->where('registration_number', 'FLEET-DOCUMENTS-001')->firstOrFail();
        $documents = VehicleDocument::query()->where('vehicle_id', $vehicle->id)->get();

        $this->assertCount(2, $documents);
        $insurance = $documents->firstWhere('document_type', 'insurance');
        $this->assertNotNull($insurance);
        $this->assertSame('2027-09-26', $insurance->expiry_date->toDateString());
        foreach ($documents as $document) {
            Storage::disk('local')->assertExists($document->path);
            $this->assertStringStartsWith('vehicles/'.$vehicle->id.'/documents/', $document->path);
        }

        $this->actingAs($user)
            ->get('/vehicles/'.$vehicle->id.'/edit')
            ->assertOk()
            ->assertSee('Vehicle Documents')
            ->assertSee('data-vehicle-document-picker', false)
            ->assertSee('class="visually-hidden" data-vehicle-document-input', false)
            ->assertSee('aria-label="Add document"', false)
            ->assertSee('insurance.pdf')
            ->assertSee('Sep 26, 2027');

        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertSee('Registration Certificate (RC)')
            ->assertSee('insurance.pdf')
            ->assertSee('src="'.route('vehicles.documents.show', [$vehicle, $documents->firstWhere('document_type', 'registration_certificate')]).'"', false)
            ->assertSee('alt="registration.jpg"', false);

        $this->get(route('vehicles.documents.show', [$vehicle, $documents->firstWhere('document_type', 'registration_certificate')]))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');

        $this->get(route('vehicles.documents.show', [$vehicle, $insurance]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $oldInsurancePath = $insurance->path;
        $this->put('/vehicles/'.$vehicle->id, [
            'owner_id' => $owner->id,
            'registration_number' => 'FLEET-DOCUMENTS-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'documents' => [[
                'document_type' => 'insurance',
                'expiry_date' => '2028-09-26',
                'file' => UploadedFile::fake()->create('insurance-renewed.pdf', 100, 'application/pdf'),
            ]],
        ])->assertRedirect('/vehicles');

        $this->assertDatabaseCount('vehicle_documents', 2);
        $renewedInsurance = VehicleDocument::query()
            ->where('vehicle_id', $vehicle->id)
            ->where('document_type', 'insurance')
            ->firstOrFail();
        $this->assertNotSame($oldInsurancePath, $renewedInsurance->path);
        Storage::disk('local')->assertExists($renewedInsurance->path);

        $registration = $documents->firstWhere('document_type', 'registration_certificate');
        $this->put('/vehicles/'.$vehicle->id, [
            'owner_id' => $owner->id,
            'registration_number' => 'FLEET-DOCUMENTS-001',
            'make' => 'Toyota',
            'model' => 'Camry',
            'delete_documents' => [$registration->id],
            'documents' => [[
                'document_type' => 'registration_certificate',
                'file' => UploadedFile::fake()->image('registration-renewed.jpg'),
            ]],
        ])->assertRedirect('/vehicles');

        $this->assertDatabaseMissing('vehicle_documents', ['id' => $registration->id]);
        $this->assertDatabaseCount('vehicle_documents', 2);
        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertDontSee('registration.jpg')
            ->assertSee('registration-renewed.jpg');
    }

    public function test_vehicle_document_type_cannot_be_selected_twice_in_one_submission(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['status' => 'active']);
        $owner = Owner::factory()->create();
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->from('/vehicles/create')
            ->post('/vehicles', [
                'owner_id' => $owner->id,
                'registration_number' => 'FLEET-DUPLICATE-DOC-001',
                'make' => 'Toyota',
                'model' => 'Camry',
                'documents' => [
                    [
                        'document_type' => 'registration_certificate',
                        'file' => UploadedFile::fake()->image('rc-one.jpg'),
                    ],
                    [
                        'document_type' => 'registration_certificate',
                        'file' => UploadedFile::fake()->image('rc-two.jpg'),
                    ],
                ],
            ])
            ->assertRedirect('/vehicles/create')
            ->assertSessionHasErrors('documents.1.document_type');

        $this->assertDatabaseMissing('vehicles', [
            'registration_number' => 'FLEET-DUPLICATE-DOC-001',
        ]);
    }

    public function test_vehicle_create_edit_and_detail_pages_render(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create();
        $vehicle = Vehicle::create([
            'owner_id' => $owner->id,
            'name' => 'Honda Civic',
            'registration_number' => 'FLEET-PAGES-001',
            'make' => 'Honda',
            'model' => 'Civic',
            'status' => 'available',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/vehicles/create')
            ->assertOk()
            ->assertSee($owner->name.' ('.$owner->owner_series.')')
            ->assertSee('data-crm-language-toggle', false)
            ->assertSee('crm-hindi-translation', false)
            ->assertSee('Vehicle Details')
            ->assertSee('placeholder="e.g. MH02AB1234"', false)
            ->assertSee('placeholder="e.g. 2022"', false)
            ->assertSee('placeholder="Select date"', false)
            ->assertSee('data-flatpickr', false)
            ->assertDontSee('type="date"', false)
            ->assertSee('data-image-picker', false)
            ->assertSee('data-image-preview', false)
            ->assertSee('multiple', false)
            ->assertSee('Vehicle Use & Owner Terms', false)
            ->assertSeeText('Distance Driven (अब तक चली दूरी, km)')
            ->assertSeeText('Fuel in Tank (%) (टंकी में ईंधन)')
            ->assertSeeText('उपलब्ध = किराये के लिए तैयार')
            ->assertSee('aria-pressed="true"', false);

        $this->get('/vehicles/'.$vehicle->id.'/edit')
            ->assertOk()
            ->assertSee('Update Vehicle');

        $this->get('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertSee('Vehicle Information')
            ->assertSee('Honda Civic')
            ->assertSee($owner->name);
    }

    public function test_vehicle_can_be_created_updated_status_changed_and_soft_deleted(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create();

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/vehicles', [
                'owner_id' => $owner->id,
                'registration_number' => 'FLEET-001',
                'make' => 'Toyota',
                'model' => 'Corolla',
                'variant' => 'GLI',
                'year' => 2025,
                'status' => 'available',
            ])
            ->assertRedirect('/vehicles');

        $vehicle = Vehicle::query()->where('registration_number', 'FLEET-001')->firstOrFail();
        $this->assertSame($owner->id, $vehicle->owner_id);
        $this->assertSame('Toyota Corolla', $vehicle->name);

        $this->put('/vehicles/'.$vehicle->id, [
            'owner_id' => $owner->id,
            'registration_number' => 'FLEET-001',
            'make' => 'Toyota',
            'model' => 'Corolla Cross',
            'variant' => 'Hybrid',
            'year' => 2025,
            'status' => 'available',
        ])->assertRedirect('/vehicles');

        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'name' => 'Toyota Corolla Cross',
        ]);

        $this->patchJson('/vehicles/'.$vehicle->id.'/status', [
            'status' => 'maintenance',
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'status' => 'maintenance',
        ]);

        $this->deleteJson('/vehicles/'.$vehicle->id)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('vehicles', ['id' => $vehicle->id]);
    }

    public function test_vehicle_registration_number_must_be_unique(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create();
        Vehicle::create([
            'owner_id' => $owner->id,
            'name' => 'Toyota Corolla',
            'registration_number' => 'FLEET-DUPLICATE',
            'make' => 'Toyota',
            'model' => 'Corolla',
            'status' => 'available',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->from('/vehicles/create')
            ->post('/vehicles', [
                'owner_id' => $owner->id,
                'registration_number' => 'FLEET-DUPLICATE',
                'make' => 'Honda',
                'model' => 'Civic',
                'status' => 'available',
            ])
            ->assertRedirect('/vehicles/create')
            ->assertSessionHasErrors('registration_number');
    }

    public function test_vehicle_can_be_created_without_form_fields(): void
    {
        $user = User::factory()->create([
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/vehicles', [
                'owner_id' => '',
                'registration_number' => '',
                'make' => '',
                'model' => '',
                'monthly_owner_rent' => '',
                'status' => '',
            ])
            ->assertRedirect('/vehicles');

        $vehicle = Vehicle::query()->latest('id')->firstOrFail();
        $this->assertNull($vehicle->owner_id);
        $this->assertNull($vehicle->registration_number);
        $this->assertSame('available', $vehicle->status);
    }
}
