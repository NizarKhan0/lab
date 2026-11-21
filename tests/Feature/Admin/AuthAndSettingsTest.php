<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Livewire\Admin\LabSettingsEditor;
use App\Models\LabApp;
use App\Models\LabSetting;
use App\Models\UptimeSnapshot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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
            ->assertSee('Portal & Health Check Configuration');

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->set('site_title', 'MyLabCore Staging')
            ->set('tagline', 'Private Server Command Center')
            ->set('description', 'Updated lab description.')
            ->call('save')
            ->assertHasNoErrors();

        $settings = LabSetting::current();

        $this->assertSame('MyLabCore Staging', $settings->site_title);
        $this->assertSame('Private Server Command Center', $settings->tagline);
        $this->assertSame('Updated lab description.', $settings->description);
    }

    public function test_check_health_now_probes_active_services_and_updates_timestamp(): void
    {
        $user = User::factory()->create();

        $app = LabApp::query()->create([
            'name' => 'Kilat AI',
            'slug' => 'kilat',
            'url' => 'https://kilat.mylabcore.com/',
            'category' => 'public_demo',
            'visibility' => 'public',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Http::fake([
            'https://kilat.mylabcore.com/*' => Http::response('OK', 200),
        ]);

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->call('checkHealthNow')
            ->assertHasNoErrors();

        $this->assertNotNull(LabSetting::current()->fresh()?->last_synced_at);
        $this->assertDatabaseHas(UptimeSnapshot::class, [
            'lab_app_id' => $app->id,
            'status' => 'up',
        ]);
    }

    public function test_admin_can_upload_and_reset_logo_and_favicon(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->set('logoUpload', UploadedFile::fake()->image('logo.png', 128, 128))
            ->set('faviconUpload', UploadedFile::fake()->image('favicon.png', 64, 64))
            ->call('save')
            ->assertHasNoErrors();

        $settings = LabSetting::current()->fresh();
        $this->assertNotNull($settings?->logo_path);
        $this->assertNotNull($settings?->favicon_path);
        Storage::disk('public')->assertExists((string) $settings->logo_path);
        Storage::disk('public')->assertExists((string) $settings->favicon_path);

        Livewire::actingAs($user)
            ->test(LabSettingsEditor::class)
            ->call('removeLogo')
            ->call('removeFavicon');

        $settings = LabSetting::current()->fresh();
        $this->assertNull($settings?->logo_path);
        $this->assertNull($settings?->favicon_path);
    }
}
