<?php

namespace Tests\Feature;

use App\Models\Owner;
use App\Models\OwnerImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OwnerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Manager',
            'email' => 'owner.manager@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->get('/owners');

        $response->assertStatus(200);
        $response->assertSee('Owners')
            ->assertSee('Delete Owner? / मालिक हटाएँ?', false)
            ->assertDontSee('deleteOwnerModal', false);
    }

    public function test_owner_list_endpoint_returns_structured_payload(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Analytics',
            'email' => 'owner.analytics@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->getJson('/owners/list');

        $response->assertOk();
        $response->assertJsonStructure([
            'success',
            'html',
            'pagination',
            'meta',
        ]);
    }

    public function test_owner_can_be_created(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Creator',
            'email' => 'owner.creator@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->post('/owners', [
            'name' => 'Apex Motors',
            'email' => 'owners@apexmotors.com',
            'phone' => '+1234567890',
            'status' => 'active',
            'agreement_state' => 'active',
            'monthly_payout' => 5200.00,
            'address' => '12 Prime Avenue',
            'city' => 'Dubai',
            'state' => 'Dubai',
            'country' => 'UAE',
            'pin_code' => '12345',
            'ifsc_code' => 'ABCD0123456',
        ]);

        $response->assertRedirect('/owners');
        $this->assertDatabaseHas('owners', [
            'email' => 'owners@apexmotors.com',
        ]);

        $owner = Owner::query()->where('email', 'owners@apexmotors.com')->firstOrFail();
        $this->assertSame(sprintf('OWN-%s-%03d', now()->year, $owner->id), $owner->owner_series);
        $this->assertSame('Dubai', $owner->state);
        $this->assertSame('12345', $owner->pin_code);
        $this->assertSame('ABCD0123456', $owner->ifsc_code);

        $listResponse = $this->actingAs($user)->getJson('/owners/list');
        $listResponse->assertOk();
        $this->assertStringContainsString($owner->owner_series, $listResponse->json('html'));
    }

    public function test_multiple_owner_photos_can_be_uploaded_and_viewed(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['status' => 'active']);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->post('/owners', [
                'name' => 'Photo Owner',
                'email' => 'photo.owner@example.com',
                'images' => [
                    UploadedFile::fake()->image('owner-front.jpg'),
                    UploadedFile::fake()->image('owner-id.png'),
                ],
            ])
            ->assertRedirect('/owners');

        $owner = Owner::query()->where('email', 'photo.owner@example.com')->firstOrFail();
        $images = OwnerImage::query()->where('owner_id', $owner->id)->get();

        $this->assertCount(2, $images);
        foreach ($images as $image) {
            Storage::disk('public')->assertExists($image->path);
        }

        $this->actingAs($user)
            ->get('/owners/'.$owner->id)
            ->assertOk()
            ->assertSee('data-owner-image-gallery', false)
            ->assertSee('owner-front.jpg')
            ->assertSee('owner-id.png');

        $this->get('/owners/'.$owner->id.'/edit')
            ->assertOk()
            ->assertSee('data-image-picker', false)
            ->assertSee('owner-front.jpg')
            ->assertSee('owner-id.png');

        $this->put('/owners/'.$owner->id, [
            'name' => 'Photo Owner',
            'email' => 'photo.owner@example.com',
            'images' => [UploadedFile::fake()->image('owner-back.jpg')],
        ])->assertRedirect('/owners');

        $this->assertDatabaseCount('owner_images', 3);
        $this->actingAs($user)
            ->get('/owners/'.$owner->id)
            ->assertOk()
            ->assertSee('owner-front.jpg')
            ->assertSee('owner-id.png')
            ->assertSee('owner-back.jpg');

        $removedImage = $images->first();
        $this->put('/owners/'.$owner->id, [
            'name' => 'Photo Owner',
            'email' => 'photo.owner@example.com',
            'delete_images' => [$removedImage->id],
        ])->assertRedirect('/owners');

        $this->assertDatabaseMissing('owner_images', ['id' => $removedImage->id]);
        $this->get('/owners/'.$owner->id)
            ->assertOk()
            ->assertDontSee('owner-front.jpg')
            ->assertSee('owner-id.png')
            ->assertSee('owner-back.jpg');
    }

    public function test_owner_can_be_created_with_empty_fields_and_receives_a_generated_owner_series(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Creator',
            'email' => 'owner.empty.creator@example.com',
            'status' => 'active',
        ]);

        Gate::before(fn () => true);

        $response = $this->actingAs($user)->post('/owners', [
            'name' => '',
            'email' => '',
            'phone' => '',
            'address' => '',
            'city' => '',
            'state' => '',
            'country' => '',
            'status' => '',
            'agreement_state' => '',
            'monthly_payout' => '',
            'bank_name' => '',
            'account_holder_name' => '',
            'bank_account_number' => '',
            'pin_code' => '',
            'ifsc_code' => '',
            'kyc_status' => '',
            'notes' => '',
        ]);

        $response->assertRedirect('/owners');

        $owner = Owner::query()->latest('id')->firstOrFail();
        $this->assertNull($owner->name);
        $this->assertNull($owner->email);
        $this->assertSame(sprintf('OWN-%s-%03d', now()->year, $owner->id), $owner->owner_series);
    }

    public function test_owner_form_previews_series_and_edit_shows_the_saved_series(): void
    {
        $user = User::factory()->create([
            'name' => 'Owner Form Viewer',
            'email' => 'owner.form.viewer@example.com',
            'status' => 'active',
        ]);
        Gate::before(fn () => true);

        $this->actingAs($user)
            ->get('/owners/create')
            ->assertOk()
            ->assertSee('data-crm-language-toggle', false)
               ->assertSee('aria-pressed="true"', false)
            ->assertSee('crm-hindi-translation', false)
            ->assertSee('value="OWN-'.now()->year.'-001"', false)
            ->assertSeeText('State')
            ->assertSeeText('PIN Code')
            ->assertSeeText('IFSC Code')
            ->assertSee('placeholder="e.g. Maharashtra"', false)
            ->assertSee('placeholder="e.g. 400001"', false)
            ->assertSee('placeholder="e.g. SBIN0001234"', false)
            ->assertDontSeeText('IBAN')
            ->assertDontSeeText('SWIFT');

        $owner = Owner::factory()->create([
            'owner_series' => 'OWN-'.now()->year.'-007',
            'state' => 'Ohio',
            'pin_code' => '43000',
            'ifsc_code' => 'ABCD0123456',
        ]);

        $this->get('/owners/'.$owner->id.'/edit')
            ->assertOk()
            ->assertSee('value="'.$owner->owner_series.'"', false);

        $this->get('/owners/'.$owner->id)
            ->assertOk()
            ->assertSee($owner->owner_series)
            ->assertSee('Ohio')
            ->assertSee('43000')
            ->assertSee('ABCD0123456')
            ->assertDontSee('SWIFT')
            ->assertDontSee('IBAN');
    }
}
