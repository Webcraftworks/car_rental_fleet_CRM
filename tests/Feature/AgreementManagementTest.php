<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\Owner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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
        $owner = Owner::factory()->create([
            'name' => 'Agreement Dropdown Owner',
            'owner_series' => 'OWN-2026-021',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/agreements');

        $response->assertStatus(200);
        $response->assertSee('Owner Agreements')
            ->assertSee('Delete Agreement? / समझौता हटाएँ?', false)
            ->assertDontSee('deleteAgreementModal', false);
        $response->assertSee($owner->name.' ('.$owner->owner_series.')');
    }

    public function test_agreement_form_previews_the_next_series_and_custom_document_picker(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Form Viewer',
            'email' => 'agreement.form.viewer@example.com',
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create([
            'name' => 'Form Dropdown Owner',
            'owner_series' => 'OWN-2026-022',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/agreements/create')
            ->assertOk()
            ->assertSee('value="AGR-'.now()->year.'-001"', false)
            ->assertSee('data-agreement-document-picker', false)
            ->assertSee('data-agreement-document-input', false)
            ->assertSee('multiple', false)
            ->assertSee('data-agreement-document-preview', false)
            ->assertSee('data-agreement-document-browse', false)
            ->assertSee('class="visually-hidden" data-agreement-document-input', false)
            ->assertSee('Agreement Series', false)
            ->assertSee($owner->name.' ('.$owner->owner_series.')')
            ->assertSee('crm-hindi-translation', false);

        $agreement = Agreement::create([
            'owner_id' => $owner->id,
            'agreement_series' => 'AGR-'.now()->year.'-007',
            'status' => 'draft',
        ]);

        $this->get('/agreements/'.$agreement->id.'/edit')
            ->assertOk()
            ->assertSee('value="'.$agreement->agreement_series.'"', false);
    }

    public function test_uploaded_agreement_document_is_stored(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Agreement Upload User',
            'email' => 'agreement.upload@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/agreements', [
                'document' => UploadedFile::fake()->create('owner-agreement.pdf', 20, 'application/pdf'),
            ])
            ->assertRedirect('/agreements');

        $agreement = Agreement::query()->latest('id')->firstOrFail();
        $this->assertSame(sprintf('AGR-%s-%03d', now()->year, $agreement->id), $agreement->agreement_series);
        Storage::disk('public')->assertExists($agreement->document_path);
    }

    public function test_multiple_agreement_documents_are_stored_and_shown(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'name' => 'Agreement Multi Upload User',
            'email' => 'agreement.multi.upload@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/agreements', [
                'documents' => [
                    UploadedFile::fake()->create('agreement.pdf', 20, 'application/pdf'),
                    UploadedFile::fake()->image('vehicle.png', 640, 480),
                ],
            ])
            ->assertRedirect('/agreements');

        $agreement = Agreement::query()->with('documents')->latest('id')->firstOrFail();

        $this->assertCount(2, $agreement->documents);
        $this->assertSame(['agreement.pdf', 'vehicle.png'], $agreement->documents->pluck('document_name')->sort()->values()->all());

        foreach ($agreement->documents as $document) {
            Storage::disk('public')->assertExists($document->document_path);
        }

        $this->get('/agreements/'.$agreement->id)
            ->assertOk()
            ->assertSee('agreement.pdf')
            ->assertSee('vehicle.png')
            ->assertSee('agreement-document-image', false);
    }

    public function test_agreement_date_fields_use_flatpickr_and_keep_iso_submission_format(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Date Viewer',
            'email' => 'agreement.date.viewer@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/agreements/create');

        $response->assertOk()
            ->assertSee('flatpickr@4.6.13/dist/flatpickr.min.js', false)
            ->assertSee('data-flatpickr', false)
            ->assertSee('data-date-format="Y-m-d"', false)
            ->assertDontSee('type="date"', false);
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
        ])->assertJsonPath('meta.total', 0);
        $this->assertStringContainsString('No Agreements Found', $response->json('html'));
    }

    public function test_agreement_list_endpoint_renders_saved_agreements(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Analyst',
            'email' => 'agreement.list@example.com',
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create([
            'name' => 'List Test Owner',
        ]);
        Agreement::create([
            'owner_id' => $owner->id,
            'agreement_series' => 'AGR-LIST-001',
            'start_date' => '2026-09-01',
            'end_date' => '2027-09-01',
            'monthly_rent' => 2500,
            'payment_due_day' => 5,
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/agreements/list');

        $response->assertOk()
            ->assertJsonPath('meta.total', 1);
        $this->assertStringContainsString('AGR-LIST-001', $response->json('html'));
        $this->assertStringContainsString('List Test Owner', $response->json('html'));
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
        $agreement = Agreement::query()->latest('id')->firstOrFail();
        $this->assertSame(sprintf('AGR-%s-%03d', now()->year, $agreement->id), $agreement->agreement_series);
        $this->assertSame($owner->id, $agreement->owner_id);
    }

    public function test_agreement_can_be_created_without_form_fields(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Creator',
            'email' => 'agreement.empty.creator@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/agreements', [
                'owner_id' => '',
                'vehicle_id' => '',
                'vehicle_reference' => '',
                'start_date' => '',
                'end_date' => '',
                'monthly_rent' => '',
                'payment_due_day' => '',
                'security_deposit' => '',
                'status' => '',
                'renewal_option' => '',
                'terms' => '',
                'notes' => '',
            ])
            ->assertRedirect('/agreements');

        $agreement = Agreement::query()->latest('id')->firstOrFail();
        $this->assertNull($agreement->owner_id);
        $this->assertSame(sprintf('AGR-%s-%03d', now()->year, $agreement->id), $agreement->agreement_series);
        $this->assertNull($agreement->start_date);
        $this->assertNull($agreement->end_date);
    }

    public function test_agreement_payment_can_be_created_without_form_fields(): void
    {
        $user = User::factory()->create([
            'name' => 'Agreement Payment Manager',
            'email' => 'agreement.payment.empty@example.com',
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create();
        $agreement = Agreement::create([
            'owner_id' => $owner->id,
            'agreement_series' => 'AGR-PAYMENT-EMPTY',
            'start_date' => '2026-09-01',
            'end_date' => '2027-09-01',
            'monthly_rent' => 1000,
            'payment_due_day' => 1,
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->postJson('/agreements/'.$agreement->id.'/payments', [
                'payment_date' => '',
                'amount' => '',
                'status' => '',
                'reference' => '',
                'notes' => '',
            ])
            ->assertCreated()
            ->assertJsonPath('payment.amount', '0.00')
            ->assertJsonPath('payment.status', 'pending');
    }

    public function test_owner_payouts_show_paid_pending_summary_and_owner_statement(): void
    {
        $user = User::factory()->create([
            'name' => 'Payout Manager',
            'email' => 'payout.manager@example.com',
            'status' => 'active',
        ]);
        $owner = Owner::factory()->create(['name' => 'Statement Owner']);
        $agreement = Agreement::create([
            'owner_id' => $owner->id,
            'agreement_series' => 'AGR-PAYOUT-001',
            'vehicle_reference' => 'CAR-001',
            'start_date' => '2026-09-01',
            'end_date' => '2027-09-01',
            'monthly_rent' => 20000,
            'payment_due_day' => 5,
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $this->actingAs($user)
            ->postJson('/agreements/'.$agreement->id.'/payments', [
                'payment_date' => '2026-09-27',
                'amount' => 20000,
                'reference' => 'BANK-SEP-001',
                'status' => 'paid',
                'notes' => 'September owner payout',
            ])
            ->assertCreated()
            ->assertJsonPath('payment.status', 'paid');

        $this->postJson('/agreements/'.$agreement->id.'/payments', [
            'payment_date' => '2026-10-05',
            'amount' => 20000,
            'reference' => 'DUE-OCT-001',
            'status' => 'pending',
        ])->assertCreated();

        $this->get('/agreements/'.$agreement->id)
            ->assertOk()
            ->assertSee('Owner Payouts')
            ->assertSee('BANK-SEP-001')
            ->assertSee('₹20,000.00');
        $this->get('/owners/'.$owner->id)
            ->assertOk()
            ->assertSee('Payout Statement')
            ->assertSee('AGR-PAYOUT-001')
            ->assertSee('CAR-001');
    }
}
