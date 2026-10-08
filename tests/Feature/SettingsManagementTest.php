<?php

namespace Tests\Feature;

use App\Models\CrmSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_settings_save_and_apply_to_shared_branding(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['status' => 'active']);
        Gate::before(fn () => true);

        $this->actingAs($user)->get('/settings')->assertOk()->assertSee('Settings & Client Branding', false);
        $this->post('/settings', [
            'company_name' => 'North Star Rentals',
            'contact_phone' => '+91 9999999999',
            'contact_whatsapp_number' => '+91 8888888888',
            'contact_email' => 'hello@northstar.test',
            'contact_address' => 'Main Road',
            'facebook_url' => 'https://www.facebook.com/northstar',
            'instagram_url' => 'https://www.instagram.com/northstar',
            'invoice_header' => 'North Star Rental Receipt',
            'invoice_footer' => 'Thank you from North Star.',
            'primary_color' => '#123456',
            'secondary_color' => '#654321',
            'currency' => 'INR',
            'date_format' => 'd-m-Y',
            'time_format' => 'H:i',
            'default_late_fee_per_day' => 500,
            'default_security_deposit' => 2000,
            'notification_agreement_days' => 45,
            'notification_maintenance_days' => 10,
            'payment_methods' => 'cash,upi,card',
            'logo' => UploadedFile::fake()->image('north-star.png'),
        ])->assertRedirect('/settings');

        $this->assertSame('North Star Rentals', CrmSetting::where('key', 'company_name')->value('value'));
        $this->assertSame('+91 8888888888', CrmSetting::where('key', 'contact_whatsapp_number')->value('value'));
        $this->assertSame('https://www.facebook.com/northstar', CrmSetting::where('key', 'facebook_url')->value('value'));
        $this->assertSame('https://www.instagram.com/northstar', CrmSetting::where('key', 'instagram_url')->value('value'));
        $logoPath = CrmSetting::where('key', 'logo_path')->value('value');
        Storage::disk('public')->assertExists($logoPath);
        $this->get('/dashboard')->assertOk()->assertSee('North Star Rentals');
        $this->get('/')->assertOk()
            ->assertSee('North Star Rentals')
            ->assertSee('Main Road')
            ->assertSee('https://www.facebook.com/northstar')
            ->assertSee('https://www.instagram.com/northstar')
            ->assertSee('https://wa.me/918888888888')
            ->assertSee('data-whatsapp-number="918888888888"', false);
    }
}
