<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_pages_and_ajax_search_filter_render(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = Customer::create([
            'name' => 'Blocked Test Customer',
            'phone' => '+15550001234',
            'license_number' => 'DL-CUSTOMER-100',
            'status' => 'blocked',
            'restriction_reason' => 'Repeated late returns.',
        ]);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/customers')
            ->assertOk()
            ->assertSee('Customers')
            ->assertSee('Delete Customer? / ग्राहक हटाएँ?', false)
            ->assertDontSee('deleteCustomerModal', false)
            ->assertSee('data-crm-language-toggle', false);

        $this->getJson('/customers/list?search=DL-CUSTOMER-100&status=blocked')
            ->assertOk()
            ->assertJsonStructure(['success', 'html', 'pagination', 'meta'])
            ->assertJsonPath('meta.total', 1)
            ->assertSee('Blocked Test Customer');

        $this->get('/customers/create')
            ->assertOk()
            ->assertSee('Driving Licence')
            ->assertSee('Emergency Contact')
            ->assertSee('data-agreement-document-picker', false);

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'status' => 'blocked']);
    }

    public function test_customer_can_be_created_with_private_kyc_files_and_updated(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['status' => 'active']);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/customers', [
                'name' => 'Aarav Sharma',
                'email' => 'aarav.customer@example.com',
                'phone' => '+919876543210',
                'date_of_birth' => '1994-04-12',
                'address' => '12 Lake Road',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country' => 'India',
                'pin_code' => '400001',
                'emergency_contact_name' => 'Kavita Sharma',
                'emergency_contact_phone' => '+919876543211',
                'license_number' => 'MH12-19940001234',
                'license_issued_at' => '2021-05-01',
                'license_expires_at' => '2031-05-01',
                'status' => 'active',
                'document_type' => 'driving_license',
                'documents' => [
                    UploadedFile::fake()->image('driving-licence.png'),
                    UploadedFile::fake()->create('identity-card.pdf', 100, 'application/pdf'),
                ],
            ])
            ->assertRedirect('/customers');

        $customer = Customer::query()->where('email', 'aarav.customer@example.com')->firstOrFail();
        $documents = CustomerDocument::query()->where('customer_id', $customer->id)->get();

        $this->assertSame('Mumbai', $customer->city);
        $this->assertSame('Kavita Sharma', $customer->emergency_contact_name);
        $this->assertSame('2031-05-01', $customer->license_expires_at->toDateString());
        $this->assertCount(2, $documents);
        foreach ($documents as $document) {
            Storage::disk('local')->assertExists($document->path);
        }

        $imageDocument = $documents->firstWhere('mime_type', 'image/png');
        $this->assertNotNull($imageDocument);

        $this->actingAs($user)
            ->get('/customers/'.$customer->id)
            ->assertOk()
            ->assertSee('Aarav Sharma')
            ->assertSee('Kavita Sharma')
            ->assertSee('MH12-19940001234')
            ->assertSee('driving-licence.png')
            ->assertSee('src="'.route('customers.documents.show', [$customer, $imageDocument]).'"', false);

        $this->get(route('customers.documents.show', [$customer, $imageDocument]))
            ->assertOk()
            ->assertHeader('content-type', 'image/png');

        $removedDocument = $documents->first();
        $this->put('/customers/'.$customer->id, [
            'name' => 'Aarav Sharma',
            'email' => 'aarav.customer@example.com',
            'phone' => '+919876543210',
            'city' => 'Pune',
            'license_number' => 'MH12-19940001234',
            'license_expires_at' => '2031-05-01',
            'status' => 'active',
            'delete_documents' => [$removedDocument->id],
            'document_type' => 'other',
            'documents' => [UploadedFile::fake()->create('address-proof.pdf', 80, 'application/pdf')],
        ])->assertRedirect('/customers');

        $this->assertDatabaseMissing('customer_documents', ['id' => $removedDocument->id]);
        $this->assertDatabaseCount('customer_documents', 2);
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'city' => 'Pune']);
    }

    public function test_customer_can_be_blocked_with_a_reason_and_reactivated(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $customer = Customer::create([
            'name' => 'Status Customer',
            'phone' => '+15550001235',
            'status' => 'active',
        ]);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->patchJson('/customers/'.$customer->id.'/status', ['status' => 'blocked'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('restriction_reason');

        $this->actingAs($user)
            ->patchJson('/customers/'.$customer->id.'/status', [
                'status' => 'blocked',
                'restriction_reason' => 'Licence verification required.',
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'status' => 'blocked',
            'restriction_reason' => 'Licence verification required.',
        ]);
        $this->assertDatabaseHas('customer_histories', [
            'customer_id' => $customer->id,
            'old_status' => 'active',
            'new_status' => 'blocked',
        ]);

        $this->patchJson('/customers/'.$customer->id.'/status', [
            'status' => 'blocked',
            'restriction_reason' => 'Updated licence verification note.',
        ])->assertOk();

        $this->patchJson('/customers/'.$customer->id.'/status', ['status' => 'active'])
            ->assertOk();

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'status' => 'active',
            'restriction_reason' => null,
        ]);
        $this->assertDatabaseCount('customer_histories', 3);

        $this->get('/customers/'.$customer->id)
            ->assertOk()
            ->assertSee('Account History')
            ->assertSee('Licence verification required.')
            ->assertSee('Updated licence verification note.');
    }
}