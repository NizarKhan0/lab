<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\LabSetting;
use App\Services\UptimeKumaSyncService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Lab Settings')]
class LabSettingsEditor extends Component
{
    public string $site_title = '';

    public string $tagline = '';

    public ?string $description = null;

    public ?string $uptime_kuma_url = null;

    public string $uptime_kuma_slug = 'status';

    public ?string $last_synced_human = null;

    /**
     * Load the singleton lab settings into component state.
     */
    public function mount(): void
    {
        $settings = LabSetting::current();

        $this->site_title = $settings->site_title;
        $this->tagline = $settings->tagline;
        $this->description = $settings->description;
        $this->uptime_kuma_url = $settings->uptime_kuma_url;
        $this->uptime_kuma_slug = $settings->uptime_kuma_slug;
        $this->last_synced_human = $settings->last_synced_at?->diffForHumans();
    }

    /**
     * Persist updated lab settings.
     */
    public function save(): void
    {
        $validated = $this->validate([
            'site_title' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'uptime_kuma_url' => ['nullable', 'url', 'max:255'],
            'uptime_kuma_slug' => ['required', 'string', 'max:80'],
        ]);

        LabSetting::current()->update($validated);

        Flux::toast(
            heading: 'Settings Saved',
            text: 'Lab settings and Uptime Kuma configuration have been updated.',
            variant: 'success',
        );
    }

    /**
     * Trigger an immediate Uptime Kuma status sync.
     */
    public function syncNow(UptimeKumaSyncService $syncService): void
    {
        if (! $syncService->isConfigured()) {
            Flux::toast(
                heading: 'Uptime Kuma Optional',
                text: 'No Uptime Kuma URL is configured. Sync skipped safely.',
                variant: 'warning',
            );

            return;
        }

        $syncedCount = $syncService->syncAll();
        $settings = LabSetting::current();
        $this->last_synced_human = $settings->last_synced_at?->diffForHumans();

        if ($settings->last_synced_at === null) {
            Flux::toast(
                heading: 'Sync Unreachable',
                text: 'Could not reach Uptime Kuma right now. Existing state was preserved.',
                variant: 'warning',
            );

            return;
        }

        Flux::toast(
            heading: 'Sync Complete',
            text: "Synced {$syncedCount} monitor(s) from Uptime Kuma.",
            variant: 'success',
        );
    }

    public function render(): View
    {
        return view('livewire.admin.lab-settings-editor');
    }
}
