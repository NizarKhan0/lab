<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Livewire\Admin\LabAppManager;
use App\Models\LabApp;
use App\Models\User;
use Database\Seeders\LabAppSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class LabAppManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_lab_apps_manager(): void
    {
        $this->get(route('admin.apps'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_create_edit_reorder_toggle_and_delete_lab_apps(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.apps'))
            ->assertOk()
            ->assertSee('Staging & Service Directory');

        // Create a public app
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('openCreateModal')
            ->set('name', 'Kilat AI')
            ->set('url', 'https://kilat.mylabcore.com/')
            ->set('category', 'public_demo')
            ->set('visibility', 'public')
            ->set('selectedTechStacks', ['Laravel', 'Livewire', 'Docker'])
            ->set('sort_order', 1)
            ->call('save')
            ->assertHasNoErrors();

        $kilat = LabApp::query()->where('slug', 'kilat-ai')->first();
        $this->assertNotNull($kilat);
        $this->assertSame(['Laravel', 'Livewire', 'Docker'], $kilat->tech_stack);

        // Create a client_private app (requires passcode)
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('openCreateModal')
            ->set('name', 'LPPKN Staging')
            ->set('slug', 'lppkn-staging')
            ->set('url', 'https://lppkn.mylabcore.com/')
            ->set('category', 'client_staging')
            ->set('visibility', 'client_private')
            ->set('access_passcode', '')
            ->call('save')
            ->assertHasErrors(['access_passcode']);

        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('openCreateModal')
            ->set('name', 'LPPKN Staging')
            ->set('slug', 'lppkn-staging')
            ->set('url', 'https://lppkn.mylabcore.com/')
            ->set('category', 'client_staging')
            ->set('visibility', 'client_private')
            ->set('access_passcode', 'secret-123')
            ->set('sort_order', 2)
            ->call('save')
            ->assertHasNoErrors();

        $lppkn = LabApp::query()->where('slug', 'lppkn-staging')->first();
        $this->assertNotNull($lppkn);
        $this->assertTrue(Hash::check('secret-123', (string) $lppkn->access_passcode));

        // Edit without changing passcode keeps existing hash
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('openEditModal', $lppkn->id)
            ->set('name', 'LPPKN Client Portal')
            ->call('save')
            ->assertHasNoErrors();

        $lppkn->refresh();
        $this->assertSame('LPPKN Client Portal', $lppkn->name);
        $this->assertTrue(Hash::check('secret-123', (string) $lppkn->access_passcode));

        // Reorder (moveUp)
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('moveUp', $lppkn->id);

        $this->assertLessThan($kilat->fresh()->sort_order, $lppkn->fresh()->sort_order);

        // Toggle active
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('toggleActive', $kilat->id);

        $this->assertFalse($kilat->fresh()->is_active);

        // Delete with confirmation modal
        Livewire::actingAs($user)
            ->test(LabAppManager::class)
            ->call('confirmDelete', $kilat->id)
            ->assertSet('showDeleteModal', true)
            ->call('delete');

        $this->assertDatabaseMissing('lab_apps', ['id' => $kilat->id]);
    }

    public function test_lab_app_seeder_is_idempotent(): void
    {
        $this->seed(LabAppSeeder::class);
        $this->seed(LabAppSeeder::class);

        $this->assertSame(5, LabApp::query()->count());
        $this->assertDatabaseHas('lab_apps', ['slug' => 'kilat', 'visibility' => 'public']);
        $this->assertDatabaseHas('lab_apps', ['slug' => 'bentopdf', 'visibility' => 'public', 'category' => 'internal_tool']);
        $this->assertDatabaseHas('lab_apps', ['slug' => 'lppkn-staging', 'visibility' => 'client_private']);
        $this->assertDatabaseMissing('lab_apps', ['slug' => 'uptime-kuma']);
    }
}
