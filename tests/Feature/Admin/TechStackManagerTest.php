<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Livewire\Admin\TechStackManager;
use App\Models\TechStack;
use App\Models\User;
use Database\Seeders\TechStackSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TechStackManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_tech_stacks_manager(): void
    {
        $this->get(route('admin.tech-stacks'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_create_edit_reorder_and_delete_tech_stacks(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.tech-stacks'))
            ->assertOk()
            ->assertSee('Tech Stack & Skills Catalog');

        Livewire::actingAs($user)
            ->test(TechStackManager::class)
            ->call('openCreateModal')
            ->set('name', 'Laravel')
            ->set('category', 'backend')
            ->set('sort_order', 1)
            ->call('save')
            ->assertHasNoErrors();

        Livewire::actingAs($user)
            ->test(TechStackManager::class)
            ->call('openCreateModal')
            ->set('name', 'Docker')
            ->set('category', 'devops_tools')
            ->set('sort_order', 2)
            ->call('save')
            ->assertHasNoErrors();

        $laravel = TechStack::query()->where('name', 'Laravel')->firstOrFail();
        $docker = TechStack::query()->where('name', 'Docker')->firstOrFail();

        Livewire::actingAs($user)
            ->test(TechStackManager::class)
            ->call('openEditModal', $docker->id)
            ->set('name', 'Docker Engine')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Docker Engine', $docker->fresh()?->name);

        Livewire::actingAs($user)
            ->test(TechStackManager::class)
            ->call('moveUp', $docker->id);

        $this->assertLessThan($laravel->fresh()?->sort_order, $docker->fresh()?->sort_order);

        Livewire::actingAs($user)
            ->test(TechStackManager::class)
            ->call('confirmDelete', $docker->id)
            ->assertSet('showDeleteModal', true)
            ->call('delete');

        $this->assertDatabaseMissing('tech_stacks', ['id' => $docker->id]);
    }

    public function test_tech_stack_seeder_is_idempotent(): void
    {
        $this->seed(TechStackSeeder::class);
        $this->seed(TechStackSeeder::class);

        $this->assertSame(28, TechStack::query()->count());
        $this->assertDatabaseHas('tech_stacks', ['name' => 'Laravel', 'category' => 'backend']);
        $this->assertDatabaseHas('tech_stacks', ['name' => 'Cloudflare Tunnel', 'category' => 'devops_tools']);
    }
}
