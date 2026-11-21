<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\LabSetting;
use App\Services\HealthCheckService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Title('Lab Settings')]
class LabSettingsEditor extends Component
{
    use WithFileUploads;

    public string $site_title = '';

    public string $tagline = '';

    public ?string $description = null;

    public ?TemporaryUploadedFile $logoUpload = null;

    public ?TemporaryUploadedFile $faviconUpload = null;

    public ?string $currentLogoUrl = null;

    public ?string $currentFaviconUrl = null;

    public bool $hasCustomFavicon = false;

    public ?string $last_synced_human = null;

    /**
     * Load the singleton lab settings into component state.
     */
    public function mount(): void
    {
        $this->syncBrandingState(LabSetting::current());
    }

    /**
     * Persist updated lab settings and optional branding uploads.
     */
    public function save(): void
    {
        $validated = $this->validate([
            'site_title' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'logoUpload' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'faviconUpload' => ['nullable', 'file', 'mimes:png,ico,svg,webp', 'max:1024'],
        ]);

        $settings = LabSetting::current();

        $payload = [
            'site_title' => $validated['site_title'],
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
        ];

        if ($this->logoUpload instanceof TemporaryUploadedFile) {
            if (filled($settings->logo_path)) {
                Storage::disk('public')->delete($settings->logo_path);
            }

            $storedLogo = $this->logoUpload->store('branding', 'public');
            if (is_string($storedLogo)) {
                $payload['logo_path'] = $storedLogo;
            }
        }

        if ($this->faviconUpload instanceof TemporaryUploadedFile) {
            if (filled($settings->favicon_path)) {
                Storage::disk('public')->delete($settings->favicon_path);
            }

            $storedFavicon = $this->faviconUpload->store('branding', 'public');
            if (is_string($storedFavicon)) {
                $payload['favicon_path'] = $storedFavicon;
            }
        }

        $settings->update($payload);

        $this->logoUpload = null;
        $this->faviconUpload = null;
        $this->syncBrandingState($settings->fresh() ?? $settings);

        Flux::toast(
            heading: 'Settings Saved',
            text: 'Lab portal settings and branding have been updated.',
            variant: 'success',
        );
    }

    /**
     * Remove the custom sidebar/portal logo and revert to the default emblem.
     */
    public function removeLogo(): void
    {
        $settings = LabSetting::current();

        if (filled($settings->logo_path)) {
            Storage::disk('public')->delete($settings->logo_path);
            $settings->update(['logo_path' => null]);
        }

        $this->syncBrandingState($settings->fresh() ?? $settings);

        Flux::toast(
            heading: 'Logo Reset',
            text: 'Reverted to the default MyLabCore emblem.',
            variant: 'success',
        );
    }

    /**
     * Remove the custom favicon and revert to the default SVG icon.
     */
    public function removeFavicon(): void
    {
        $settings = LabSetting::current();

        if (filled($settings->favicon_path)) {
            Storage::disk('public')->delete($settings->favicon_path);
            $settings->update(['favicon_path' => null]);
        }

        $this->syncBrandingState($settings->fresh() ?? $settings);

        Flux::toast(
            heading: 'Favicon Reset',
            text: 'Reverted to the default MyLabCore favicon.',
            variant: 'success',
        );
    }

    /**
     * Trigger an immediate HTTP health check across all active services.
     */
    public function checkHealthNow(HealthCheckService $healthCheckService): void
    {
        $checkedCount = $healthCheckService->checkAll();
        $this->last_synced_human = LabSetting::current()->last_synced_at?->diffForHumans();

        Flux::toast(
            heading: 'Health Check Complete',
            text: "Checked {$checkedCount} active service(s).",
            variant: 'success',
        );
    }

    public function render(): View
    {
        return view('livewire.admin.lab-settings-editor');
    }

    private function syncBrandingState(LabSetting $settings): void
    {
        $this->site_title = $settings->site_title;
        $this->tagline = $settings->tagline;
        $this->description = $settings->description;
        $this->currentLogoUrl = $settings->logoUrl();
        $this->currentFaviconUrl = $settings->faviconUrl();
        $this->hasCustomFavicon = filled($settings->favicon_path);
        $this->last_synced_human = $settings->last_synced_at?->diffForHumans();
    }
}
