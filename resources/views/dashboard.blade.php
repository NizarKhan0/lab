@php
    $settings = \App\Models\LabSetting::current();
    $apps = \App\Models\LabApp::with('latestSnapshot')->get();
    $totalApps = $apps->count();
    $liveApps = $apps->filter(static fn (\App\Models\LabApp $app): bool => $app->latestSnapshot?->status === 'up')->count();
    $downApps = $apps->filter(static fn (\App\Models\LabApp $app): bool => $app->latestSnapshot?->status === 'down')->count();
    $privateApps = $apps->where('visibility', 'client_private')->count();
@endphp

<x-layouts::app :title="__('Dashboard')">
    <div class="mx-auto flex w-full max-w-6xl flex-col gap-6">
        <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white/80 p-5 shadow-xs backdrop-blur-sm dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-1">
                <div class="flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                    <span class="inline-block size-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></span>
                    <span>00 // Command Overview</span>
                </div>
                <flux:heading size="xl" class="font-semibold tracking-tight">
                    {{ $settings->site_title }}
                </flux:heading>
                <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                    {{ $settings->tagline }}
                </flux:text>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <flux:button variant="outline" icon="globe-alt" :href="route('home')" target="_blank">
                    {{ __('Public Portal') }}
                </flux:button>
                <flux:button variant="outline" icon="squares-2x2" :href="route('admin.apps')" wire:navigate>
                    {{ __('Lab Apps') }}
                </flux:button>
                <flux:button variant="primary" icon="cog-6-tooth" :href="route('admin.settings')" wire:navigate>
                    {{ __('Lab Settings') }}
                </flux:button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-cyan-500/20 dark:bg-[#0A0D16]/85">
                <div class="font-mono text-xs uppercase tracking-wider text-zinc-500 dark:text-cyan-400/80">{{ __('Total Apps') }}</div>
                <div class="mt-2 font-mono text-3xl font-bold text-zinc-900 dark:text-white">{{ $totalApps }}</div>
                <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Registered lab & staging services') }}</div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-emerald-500/20 dark:bg-[#0A0D16]/85">
                <div class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('Live') }}</div>
                <div class="mt-2 font-mono text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $liveApps }}</div>
                <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Healthy & reachable') }}</div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-rose-500/20 dark:bg-[#0A0D16]/85">
                <div class="font-mono text-xs uppercase tracking-wider text-rose-600 dark:text-rose-400">{{ __('Down') }}</div>
                <div class="mt-2 font-mono text-3xl font-bold text-rose-600 dark:text-rose-400">{{ $downApps }}</div>
                <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Requires attention') }}</div>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 shadow-xs dark:border-amber-500/20 dark:bg-[#0A0D16]/85">
                <div class="font-mono text-xs uppercase tracking-wider text-amber-600 dark:text-amber-400">{{ __('Client Private') }}</div>
                <div class="mt-2 font-mono text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $privateApps }}</div>
                <div class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Passcode-protected demos') }}</div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <flux:heading size="lg">{{ __('Telemetry & Health Check') }}</flux:heading>
                    <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                        {{ __('Engine:') }}
                        <span class="font-mono text-cyan-600 dark:text-cyan-400">
                            {{ __('Built-in HTTP Health Probe (every 5 minutes)') }}
                        </span>
                    </flux:text>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2 font-mono text-xs text-zinc-600 dark:border-zinc-800 dark:bg-[#06070B] dark:text-zinc-300">
                    {{ __('Last Check:') }}
                    <span class="font-semibold text-cyan-600 dark:text-cyan-400">
                        {{ $settings->last_synced_at?->diffForHumans() ?? __('Never') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
