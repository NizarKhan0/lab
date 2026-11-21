<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Livewire\Admin\LabSettingsEditor;
use App\Models\LabSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_login_and_registration_routes_are_disabled(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
        $this->get('/sys-console/register')->assertNotFound();
    }

    public function test_sys_console_login_page_is_accessible(): void
    {
        $this->get('/sys-console/login')
            ->assertOk()
            ->assertSee('noindex, nofollow', false);
    }

    public function test_guests_are_redirected_from_admin_settings_to_sys_console_login(): void
    {
        $this->get(route('admin.settings'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_admin_can_view_dashboard_and_update_lab_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Apps')
            ->assertSee('Client Private');

        $this->actingAs($user)
            ->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Portal & Uptime Configuration');

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->set('site_title', 'MyLabCore Staging')
            ->set('tagline', 'Private Server Command Center')
            ->set('description', 'Updated lab description.')
            ->set('uptime_kuma_url', 'https://uptime.mylabcore.com')
            ->set('uptime_kuma_slug', 'main-lab')
            ->call('save')
            ->assertHasNoErrors();

        $settings = LabSetting::current();

        $this->assertSame('MyLabCore Staging', $settings->site_title);
        $this->assertSame('Private Server Command Center', $settings->tagline);
        $this->assertSame('Updated lab description.', $settings->description);
        $this->assertSame('https://uptime.mylabcore.com', $settings->uptime_kuma_url);
        $this->assertSame('main-lab', $settings->uptime_kuma_slug);
    }

    public function test_sync_now_handles_empty_url_and_valid_uptime_kuma_response(): void
    {
        $user = User::factory()->create();
        LabSetting::current()->update(['uptime_kuma_url' => null]);

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->call('syncNow')
            ->assertHasNoErrors();

        $this->assertNull(LabSetting::current()->last_synced_at);

        Http::fake([
            'https://uptime.mylabcore.com/api/status-page/status' => Http::response([
                'publicGroupList' => [
                    [
                        'monitorList' => [
                            ['id' => 1, 'name' => 'Kilat'],
                            ['id' => 2, 'name' => 'BentoPDF'],
                        ],
                    ],
                ],
            ], 200),
        ]);

        LabSetting::current()->update([
            'uptime_kuma_url' => 'https://uptime.mylabcore.com',
            'uptime_kuma_slug' => 'status',
        ]);

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->call('syncNow')
            ->assertHasNoErrors();

        $this->assertNotNull(LabSetting::current()->fresh()?->last_synced_at);
    }
}
