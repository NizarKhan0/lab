<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\LabApp;
use App\Models\LabSetting;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::public')]
class PublicLabPortal extends Component
{
    public string $categoryFilter = 'all';

    public int $perPage = 12;

    public bool $showUnlockModal = false;

    public ?int $unlockingAppId = null;

    public string $unlockingAppName = '';

    public string $passcode = '';

    /**
     * Open the passcode modal for a client-private staging app.
     */
    public function openUnlockModal(int $appId): void
    {
        $app = LabApp::query()
            ->where('is_active', true)
            ->where('visibility', 'client_private')
            ->findOrFail($appId);

        $this->resetValidation();
        $this->unlockingAppId = $app->id;
        $this->unlockingAppName = $app->name;
        $this->passcode = '';
        $this->showUnlockModal = true;
    }

    /**
     * Verify the client passcode and unlock the app URL for the current session.
     */
    public function unlockApp(): void
    {
        if ($this->unlockingAppId === null) {
            return;
        }

        $rateKey = 'unlock-lab-app:'.request()->ip().':'.$this->unlockingAppId;

        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $this->addError('passcode', 'Too many passcode attempts. Please wait a minute.');

            return;
        }

        RateLimiter::hit($rateKey, 60);

        $this->validate([
            'passcode' => ['required', 'string', 'max:100'],
        ]);

        $app = LabApp::query()
            ->where('is_active', true)
            ->where('visibility', 'client_private')
            ->findOrFail($this->unlockingAppId);

        if (! filled($app->access_passcode) || ! Hash::check($this->passcode, (string) $app->access_passcode)) {
            $this->addError('passcode', 'Invalid access passcode.');

            return;
        }

        RateLimiter::clear($rateKey);

        /** @var array<int, int> $unlocked */
        $unlocked = session()->get('unlocked_lab_apps', []);
        $unlocked[] = $app->id;
        session()->put('unlocked_lab_apps', array_values(array_unique(array_map('intval', $unlocked))));

        $this->showUnlockModal = false;
        $this->unlockingAppId = null;
        $this->unlockingAppName = '';
        $this->passcode = '';

        Flux::toast(
            heading: 'Access Granted',
            text: "{$app->name} has been unlocked for this session.",
            variant: 'success',
        );
    }

    #[Computed]
    public function settings(): LabSetting
    {
        return LabSetting::current();
    }

    /**
     * @return array<int, int>
     */
    #[Computed]
    public function unlockedAppIds(): array
    {
        /** @var array<int, mixed> $ids */
        $ids = session()->get('unlocked_lab_apps', []);

        return array_values(array_unique(array_map('intval', $ids)));
    }

    /**
     * Reset pagination limit when switching categories.
     */
    public function updatedCategoryFilter(): void
    {
        $this->perPage = 12;
    }

    /**
     * Reveal the next batch of public services.
     */
    public function loadMore(): void
    {
        $this->perPage += 12;
    }

    /**
     * @return Collection<int, LabApp>
     */
    #[Computed]
    public function allPublicApps(): Collection
    {
        return LabApp::query()
            ->with('latestSnapshot')
            ->where('is_active', true)
            ->whereIn('visibility', ['public', 'client_private'])
            ->when($this->categoryFilter !== 'all', function ($query): void {
                $query->where('category', $this->categoryFilter);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return Collection<int, LabApp>
     */
    #[Computed]
    public function publicApps(): Collection
    {
        return $this->allPublicApps()->take($this->perPage);
    }

    #[Computed]
    public function remainingPublicAppsCount(): int
    {
        return max(0, $this->allPublicApps()->count() - $this->perPage);
    }

    /**
     * @return Collection<int, LabApp>
     */
    #[Computed]
    public function internalApps(): Collection
    {
        if (! auth()->check()) {
            return new Collection;
        }

        return LabApp::query()
            ->with('latestSnapshot')
            ->where('is_active', true)
            ->where('visibility', 'internal')
            ->when($this->categoryFilter !== 'all', function ($query): void {
                $query->where('category', $this->categoryFilter);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array{live: int, down: int, total: int, has_telemetry: bool}
     */
    #[Computed]
    public function summary(): array
    {
        $all = $this->allPublicApps()->concat($this->internalApps());
        $live = $all->filter(static fn (LabApp $app): bool => $app->latestSnapshot?->status === 'up')->count();
        $down = $all->filter(static fn (LabApp $app): bool => $app->latestSnapshot?->status === 'down')->count();

        return [
            'live' => $live,
            'down' => $down,
            'total' => $all->count(),
            'has_telemetry' => ($live + $down) > 0,
        ];
    }

    public function render(): View
    {
        return view('livewire.public-lab-portal')
            ->layoutData(['title' => $this->settings()->site_title]);
    }
}
