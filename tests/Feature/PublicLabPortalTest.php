<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\PublicLabPortal;
use App\Models\LabApp;
use App\Models\LabSetting;
use App\Models\UptimeSnapshot;
use App\Models\User;
use App\Services\HealthCheckService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class PublicLabPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_visitors_see_public_and_locked_private_apps_but_not_internal_apps(): void
    {
        LabSetting::current()->update(['site_title' => 'Nizar Lab Hub']);

        LabApp::query()->create([
            'name' => 'Kilat AI',
            'slug' => 'kilat',
            'url' => 'https://kilat.mylabcore.com/',
            'category' => 'public_demo',
            'visibility' => 'public',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        LabApp::query()->create([
            'name' => 'LPPKN Staging',
            'slug' => 'lppkn-staging',
            'url' => 'https://lppkn.mylabcore.com/',
            'category' => 'client_staging',
            'visibility' => 'client_private',
            'access_passcode' => Hash::make('client-pass'),
            'sort_order' => 2,
            'is_active' => true,
        ]);

        LabApp::query()->create([
            'name' => 'BentoPDF Internal',
            'slug' => 'bentopdf',
            'url' => 'https://bentopdf.mylabcore.com/',
            'category' => 'internal_tool',
            'visibility' => 'internal',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>', false)
            ->assertSee('Nizar Lab Hub')
            ->assertSee('Kilat AI')
            ->assertSee('kilat.mylabcore.com')
            ->assertSee('LPPKN Staging')
            ->assertSee('Enter Passcode to Unlock')
            ->assertDontSee('https://lppkn.mylabcore.com/')
            ->assertDontSee('BentoPDF Internal')
            ->assertDontSee('/sys-console/login');
    }

    public function test_authenticated_admin_can_see_internal_apps_on_portal(): void
    {
        $user = User::factory()->create();

        LabApp::query()->create([
            'name' => 'BentoPDF Internal',
            'slug' => 'bentopdf',
            'url' => 'https://bentopdf.mylabcore.com/',
            'category' => 'internal_tool',
            'visibility' => 'internal',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Console')
            ->assertSee('Internal Lab Tools (Admin Only)')
            ->assertSee('BentoPDF Internal');
    }

    public function test_client_private_passcode_validation_and_session_unlock(): void
    {
        $privateApp = LabApp::query()->create([
            'name' => 'LPPKN Staging',
            'slug' => 'lppkn-staging',
            'url' => 'https://lppkn.mylabcore.com/',
            'category' => 'client_staging',
            'visibility' => 'client_private',
            'access_passcode' => Hash::make('secret-demo'),
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Livewire::test(PublicLabPortal::class)
            ->call('openUnlockModal', $privateApp->id)
            ->set('passcode', 'wrong-pass')
            ->call('unlockApp')
            ->assertHasErrors(['passcode'])
            ->assertDontSee('https://lppkn.mylabcore.com/');

        Livewire::test(PublicLabPortal::class)
            ->call('openUnlockModal', $privateApp->id)
            ->set('passcode', 'secret-demo')
            ->call('unlockApp')
            ->assertHasNoErrors()
            ->assertSee('https://lppkn.mylabcore.com/');
    }

    public function test_health_check_service_records_up_and_down_snapshots(): void
    {
        $kilat = LabApp::query()->create([
            'name' => 'Kilat AI',
            'slug' => 'kilat',
            'url' => 'https://kilat.mylabcore.com/',
            'category' => 'public_demo',
            'visibility' => 'public',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $downApp = LabApp::query()->create([
            'name' => 'Down Service',
            'slug' => 'down-service',
            'url' => 'https://down.mylabcore.com/',
            'category' => 'public_demo',
            'visibility' => 'public',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Http::fake([
            'https://kilat.mylabcore.com/*' => Http::response('OK', 200),
            'https://down.mylabcore.com/*' => Http::response('Server Error', 500),
        ]);

        $checked = app(HealthCheckService::class)->checkAll();

        $this->assertSame(2, $checked);

        $upSnapshot = UptimeSnapshot::query()->where('lab_app_id', $kilat->id)->first();
        $this->assertNotNull($upSnapshot);
        $this->assertSame('up', $upSnapshot->status);
        $this->assertNotNull($upSnapshot->latency_ms);

        $downSnapshot = UptimeSnapshot::query()->where('lab_app_id', $downApp->id)->first();
        $this->assertNotNull($downSnapshot);
        $this->assertSame('down', $downSnapshot->status);

        $this->artisan('lab:check-health')->assertSuccessful();
    }

    public function test_load_more_appears_when_public_apps_exceed_twelve(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            LabApp::query()->create([
                'name' => "Lab Service {$i}",
                'slug' => "lab-service-{$i}",
                'url' => "https://app{$i}.mylabcore.com/",
                'category' => 'public_demo',
                'visibility' => 'public',
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }

        Livewire::test(PublicLabPortal::class)
            ->assertSee('Lab Service 1')
            ->assertSee('Lab Service 12')
            ->assertDontSee('Lab Service 13')
            ->assertSee('Load More (3 remaining)')
            ->call('loadMore')
            ->assertSee('Lab Service 15')
            ->assertDontSee('Load More');
    }
}
