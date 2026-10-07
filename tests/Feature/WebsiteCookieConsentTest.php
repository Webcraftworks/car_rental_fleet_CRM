<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Models\User;
use Tests\TestCase;

class WebsiteCookieConsentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        $this->app['url']->forceRootUrl('http://localhost');
    }

    public function test_website_cookie_choice_is_recorded_anonymously(): void
    {
        $visitorId = '4ef88f1c-7590-43d0-8659-506ed2a446ed';

        $response = $this->withHeader('User-Agent', 'Test Browser 1.0')
            ->postJson(route('website.cookie-consents.store'), [
                'visitor_id' => $visitorId,
                'decision' => 'rejected_optional',
                'essential' => true,
                'preferences' => false,
                'analytics' => false,
                'marketing' => false,
                'page_path' => '/cars',
            ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('website_cookie_consents', [
            'visitor_id' => $visitorId,
            'decision' => 'rejected_optional',
            'essential' => true,
            'preferences' => false,
            'analytics' => false,
            'marketing' => false,
            'page_path' => '/cars',
            'user_agent' => 'Test Browser 1.0',
        ]);
        $this->assertNotContains('ip_address', DB::getSchemaBuilder()->getColumnListing('website_cookie_consents'));

        Gate::before(fn () => true);
        $admin = User::factory()->create(['status' => 'active']);
        $this->actingAs($admin)
            ->get(route('settings.cookie-consents'))
            ->assertOk()
            ->assertSee($visitorId)
            ->assertSee('Test Browser 1.0');
    }

    public function test_accepted_all_requires_every_optional_category(): void
    {
        $this->postJson(route('website.cookie-consents.store'), [
            'visitor_id' => '4ef88f1c-7590-43d0-8659-506ed2a446ed',
            'decision' => 'accepted_all',
            'essential' => true,
            'preferences' => true,
            'analytics' => false,
            'marketing' => true,
            'page_path' => '/',
        ])->assertUnprocessable();
    }
}
