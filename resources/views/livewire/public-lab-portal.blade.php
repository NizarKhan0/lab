<div class="mx-auto w-full max-w-7xl px-3.5 py-4 sm:px-6 sm:py-6 lg:px-8">
    <header class="flex flex-col gap-3.5 rounded-2xl border border-zinc-200 bg-white/90 p-3.5 shadow-xs backdrop-blur-md dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:p-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-start justify-between gap-3">
            <div class="flex min-w-0 items-center gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-cyan-500/30 bg-cyan-500/10 font-mono text-sm font-bold text-cyan-600 dark:text-cyan-400">
                    @if ($this->settings->logoUrl())
                        <img src="{{ $this->settings->logoUrl() }}" alt="{{ $this->settings->site_title }}" class="size-full object-cover" />
                    @else
                        <x-app-logo-icon class="size-6" />
                    @endif
                </div>
                <div class="min-w-0">
                    <div class="truncate font-mono text-sm font-bold uppercase tracking-wider text-zinc-900 dark:text-white">
                        {{ $this->settings->site_title }}
                    </div>
                    <div class="line-clamp-1 text-xs text-zinc-500 dark:text-zinc-400 sm:line-clamp-none">
                        {{ $this->settings->tagline }}
                    </div>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-1.5 lg:hidden">
                <button
                    type="button"
                    x-data
                    x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                    class="inline-flex size-9 cursor-pointer items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-700 transition hover:border-cyan-500/40 dark:border-zinc-800 dark:bg-[#06070B] dark:text-zinc-300"
                    aria-label="Toggle theme"
                >
                    <flux:icon.sun class="hidden size-4 dark:block" />
                    <flux:icon.moon class="block size-4 dark:hidden" />
                </button>

                @auth
                    <flux:button size="sm" variant="outline" icon="command-line" :href="route('dashboard')" wire:navigate aria-label="Console" />
                @endauth
            </div>
        </div>

        <div class="flex items-center justify-between gap-2 lg:justify-end">
            <div class="grid w-full grid-cols-2 gap-1 rounded-xl border border-zinc-200 bg-zinc-100/80 p-1 dark:border-zinc-800 dark:bg-[#06070B] sm:flex sm:w-auto sm:flex-nowrap sm:items-center">
                @foreach ([
                    'all' => 'All',
                    'public_demo' => 'Public Demos',
                    'client_staging' => 'Client Staging',
                    'internal_tool' => 'Tools',
                ] as $value => $label)
                    <button
                        type="button"
                        wire:click="$set('categoryFilter', '{{ $value }}')"
                        class="cursor-pointer truncate rounded-lg px-2.5 py-1.5 text-center font-mono text-xs transition sm:py-1 {{ $categoryFilter === $value ? 'bg-cyan-600 font-semibold text-white shadow-xs dark:bg-cyan-500 dark:text-zinc-950' : 'text-zinc-600 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}"
                    >
                        {{ __($label) }}
                    </button>
                @endforeach
            </div>

            <div class="hidden shrink-0 items-center gap-2 lg:flex">
                <button
                    type="button"
                    x-data
                    x-on:click="$flux.appearance = $flux.appearance === 'dark' ? 'light' : 'dark'"
                    class="inline-flex size-9 cursor-pointer items-center justify-center rounded-xl border border-zinc-200 bg-white text-zinc-700 transition hover:border-cyan-500/40 dark:border-zinc-800 dark:bg-[#06070B] dark:text-zinc-300"
                    aria-label="Toggle theme"
                >
                    <flux:icon.sun class="hidden size-4 dark:block" />
                    <flux:icon.moon class="block size-4 dark:hidden" />
                </button>

                @auth
                    <flux:button size="sm" variant="outline" icon="command-line" :href="route('dashboard')" wire:navigate>
                        {{ __('Console') }}
                    </flux:button>
                @endauth
            </div>
        </div>
    </header>

    <div class="mt-6 flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white/80 px-4 py-3 dark:border-cyan-500/15 dark:bg-[#0A0D16]/75 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-3 font-mono text-xs uppercase tracking-wider">
            <span class="text-cyan-600 dark:text-cyan-400">SELF-HOSTED STAGING LAB //</span>
            @if ($this->summary['has_telemetry'])
                <span class="inline-flex items-center gap-1.5 text-emerald-600 dark:text-emerald-400">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    {{ $this->summary['live'] }} {{ __('LIVE') }}
                </span>
                <span class="inline-flex items-center gap-1.5 text-rose-600 dark:text-rose-400">
                    <span class="size-2 rounded-full bg-rose-500"></span>
                    {{ $this->summary['down'] }} {{ __('DOWN') }}
                </span>
            @endif
            <span class="text-zinc-600 dark:text-zinc-300">
                {{ $this->summary['total'] }} {{ __('ACTIVE SERVICES') }}
            </span>
        </div>

        @if ($this->settings->last_synced_at)
            <div class="font-mono text-xs text-zinc-500 dark:text-zinc-400">
                {{ __('SYNCED:') }}
                <span class="text-zinc-800 dark:text-zinc-200">
                    {{ $this->settings->last_synced_at->diffForHumans() }}
                </span>
            </div>
        @endif
    </div>

    @if (filled($this->settings->description))
        <p class="mt-4 text-sm text-zinc-600 dark:text-zinc-400">
            {{ $this->settings->description }}
        </p>
    @endif

    @if ($this->publicApps->isNotEmpty() || ! auth()->check() || $this->internalApps->isEmpty())
    <section class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
        @forelse ($this->publicApps as $app)
            @php
                $snapshot = $app->latestSnapshot;
                $status = $snapshot?->status ?? 'unknown';
                $isPrivate = $app->visibility === 'client_private';
                $isUnlocked = ! $isPrivate || in_array($app->id, $this->unlockedAppIds, true);
                $displayHost = parse_url($app->url, PHP_URL_HOST) ?: $app->url;
            @endphp

            <article wire:key="public-app-{{ $app->id }}" class="flex h-full min-w-0 flex-col justify-between rounded-2xl border border-zinc-200 bg-white p-4 shadow-xs transition hover:border-cyan-500/40 dark:border-zinc-800 dark:bg-[#0A0D16]/90 dark:hover:border-cyan-500/40 sm:p-5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        @if ($status === 'up')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-emerald-700 dark:text-emerald-300">
                                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                                LIVE @if ($snapshot?->latency_ms !== null) {{ $snapshot->latency_ms }}ms @endif
                            </span>
                        @elseif ($status === 'down')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-500/30 bg-rose-500/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-rose-700 dark:text-rose-300">
                                <span class="size-1.5 rounded-full bg-rose-500"></span>
                                DOWN
                            </span>
                        @elseif ($status === 'maintenance')
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-amber-700 dark:text-amber-300">
                                <span class="size-1.5 rounded-full bg-amber-500"></span>
                                MAINTENANCE
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-cyan-700 dark:text-cyan-300">
                                <span class="size-1.5 rounded-full bg-cyan-500"></span>
                                ACTIVE
                            </span>
                        @endif

                        @if ($isPrivate)
                            <span class="inline-flex items-center gap-1 rounded-full border border-amber-500/30 bg-amber-500/10 px-2 py-0.5 font-mono text-[11px] text-amber-700 dark:text-amber-300">
                                <flux:icon.lock-closed class="size-3" />
                                {{ $isUnlocked ? __('UNLOCKED') : __('CLIENT PRIVATE') }}
                            </span>
                        @endif
                    </div>

                    <h2 class="mt-3 text-lg font-semibold text-zinc-900 dark:text-white">
                        {{ $app->name }}
                    </h2>

                    <div class="mt-0.5 truncate font-mono text-xs text-cyan-600 dark:text-cyan-400">
                        {{ $isUnlocked ? $displayHost : 'Protected Staging Environment' }}
                    </div>

                    <p class="mt-2 line-clamp-2 min-h-10 text-sm text-zinc-600 dark:text-zinc-400">
                        {{ $app->description ?: '—' }}
                    </p>

                    @if (! empty($app->tech_stack))
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($app->tech_stack as $tech)
                                <span class="rounded bg-zinc-100 px-2 py-0.5 font-mono text-[11px] text-zinc-600 dark:bg-zinc-800/90 dark:text-zinc-300">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-5 border-t border-zinc-100 pt-4 dark:border-zinc-800/80">
                    @if ($isUnlocked)
                        <flux:button
                            variant="outline"
                            class="w-full justify-between"
                            icon-trailing="arrow-top-right-on-square"
                            :href="$app->url"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            {{ match ($app->category) {
                                'client_staging' => __('Launch Staging'),
                                'internal_tool' => __('Open Tool'),
                                default => __('Launch App'),
                            } }}
                        </flux:button>
                    @else
                        <flux:button
                            variant="primary"
                            class="w-full justify-between"
                            icon="lock-closed"
                            wire:click="openUnlockModal({{ $app->id }})"
                        >
                            {{ __('Enter Passcode to Unlock') }}
                        </flux:button>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-zinc-300 bg-white/60 p-10 text-center text-sm text-zinc-500 dark:border-zinc-800 dark:bg-[#0A0D16]/60 dark:text-zinc-400">
                {{ __('No public services match the selected category.') }}
            </div>
        @endforelse
    </section>
    @endif

    @if ($this->remainingPublicAppsCount > 0)
        <div class="mt-6 flex justify-center">
            <flux:button
                type="button"
                variant="outline"
                icon="chevron-down"
                wire:click="loadMore"
                wire:loading.attr="disabled"
                wire:target="loadMore"
            >
                {{ __('Load More') }} ({{ $this->remainingPublicAppsCount }} {{ __('remaining') }})
            </flux:button>
        </div>
    @endif

    @if (auth()->check() && $this->internalApps->isNotEmpty())
        <section class="mt-10 space-y-4">
            <div class="flex items-center gap-2 border-b border-zinc-200 pb-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:border-zinc-800 dark:text-cyan-400">
                <flux:icon.shield-check class="size-4" />
                <span>{{ __('Internal Services (Admin Only)') }}</span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                @foreach ($this->internalApps as $app)
                    @php
                        $snapshot = $app->latestSnapshot;
                        $status = $snapshot?->status ?? 'unknown';
                    @endphp
                    <article wire:key="internal-app-{{ $app->id }}" class="flex h-full min-w-0 flex-col justify-between rounded-2xl border border-cyan-500/20 bg-white p-4 shadow-xs dark:bg-[#0A0D16]/90 sm:p-5">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 font-mono text-[11px] uppercase {{ $status === 'up' ? 'text-emerald-600 dark:text-emerald-400' : ($status === 'down' ? 'text-rose-600 dark:text-rose-400' : 'text-cyan-600 dark:text-cyan-400') }}">
                                    <span class="size-1.5 rounded-full {{ $status === 'up' ? 'bg-emerald-500' : ($status === 'down' ? 'bg-rose-500' : 'bg-cyan-500') }}"></span>
                                    @if ($status === 'up')
                                        LIVE @if ($snapshot?->latency_ms !== null) {{ $snapshot->latency_ms }}ms @endif
                                    @elseif ($status === 'unknown')
                                        ACTIVE
                                    @else
                                        {{ strtoupper($status) }}
                                    @endif
                                </span>
                                <span class="rounded bg-cyan-500/10 px-2 py-0.5 font-mono text-[10px] uppercase text-cyan-700 dark:text-cyan-300">
                                    INTERNAL
                                </span>
                            </div>

                            <h3 class="mt-3 text-base font-semibold text-zinc-900 dark:text-white">{{ $app->name }}</h3>
                            <div class="mt-0.5 truncate font-mono text-xs text-cyan-600 dark:text-cyan-400">
                                {{ parse_url($app->url, PHP_URL_HOST) ?: $app->url }}
                            </div>

                            <p class="mt-2 line-clamp-2 min-h-10 text-sm text-zinc-600 dark:text-zinc-400">
                                {{ $app->description ?: '—' }}
                            </p>

                            @if (! empty($app->tech_stack))
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ($app->tech_stack as $tech)
                                        <span class="rounded bg-zinc-100 px-2 py-0.5 font-mono text-[11px] text-zinc-600 dark:bg-zinc-800/90 dark:text-zinc-300">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 pt-3">
                            <flux:button
                                size="sm"
                                variant="outline"
                                class="w-full justify-between"
                                icon-trailing="arrow-top-right-on-square"
                                :href="$app->url"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                {{ match ($app->category) {
                                    'client_staging' => __('Launch Staging'),
                                    'internal_tool' => __('Open Tool'),
                                    default => __('Launch App'),
                                } }}
                            </flux:button>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <flux:modal wire:model="showUnlockModal" class="w-full max-w-md">
        <form wire:submit="unlockApp" class="space-y-4">
            <div>
                <flux:heading size="lg">{{ __('Unlock Staging Demo') }}</flux:heading>
                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ __('Enter the client access passcode for') }}
                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $unlockingAppName }}</span>.
                </flux:text>
            </div>

            <flux:input
                wire:model="passcode"
                :label="__('Access Passcode')"
                type="password"
                viewable
                required
                autofocus
                placeholder="Enter passcode..."
            />

            <div class="flex justify-end gap-2 pt-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showUnlockModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button type="submit" variant="primary" icon="lock-open">
                    {{ __('Unlock & Launch') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>
