<section class="mx-auto w-full max-w-4xl space-y-6">
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white/80 p-5 shadow-xs backdrop-blur-sm dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <div class="flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                <span class="inline-block size-2 rounded-full bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
                <span>01 // Lab Settings</span>
            </div>
            <flux:heading size="xl" class="font-semibold tracking-tight">
                {{ __('Portal & Uptime Configuration') }}
            </flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                {{ __('Manage public branding and optional Uptime Kuma status page synchronization.') }}
            </flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button
                type="button"
                variant="outline"
                icon="arrow-path"
                wire:click="syncNow"
                wire:loading.attr="disabled"
                wire:target="syncNow"
            >
                <span wire:loading.remove wire:target="syncNow">{{ __('Sync Uptime Now') }}</span>
                <span wire:loading wire:target="syncNow">{{ __('Syncing...') }}</span>
            </flux:button>

            <flux:button
                type="submit"
                form="lab-settings-form"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                {{ __('Save Settings') }}
            </flux:button>
        </div>
    </div>

    <form id="lab-settings-form" wire:submit="save" class="space-y-6">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80">
            <div class="mb-5 flex items-center justify-between border-b border-zinc-200 pb-3 dark:border-zinc-800">
                <div>
                    <flux:heading size="lg">{{ __('Portal Identity') }}</flux:heading>
                    <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Displayed in the public lab header and metadata.') }}
                    </flux:text>
                </div>
                <span class="rounded-md border border-cyan-500/30 bg-cyan-500/10 px-2.5 py-1 font-mono text-xs text-cyan-700 dark:text-cyan-300">
                    PUBLIC HUD
                </span>
            </div>

            <div class="grid gap-5">
                <flux:input
                    wire:model="site_title"
                    :label="__('Site Title')"
                    type="text"
                    required
                    placeholder="MyLabCore"
                />

                <flux:input
                    wire:model="tagline"
                    :label="__('Tagline')"
                    type="text"
                    required
                    placeholder="Self-Hosted Staging Lab & Service Command Center"
                />

                <flux:textarea
                    wire:model="description"
                    :label="__('Description')"
                    rows="3"
                    placeholder="Describe your self-hosted staging hub and service directory..."
                />
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-2 border-b border-zinc-200 pb-3 dark:border-zinc-800">
                <div>
                    <flux:heading size="lg">{{ __('Uptime Kuma Integration (Optional)') }}</flux:heading>
                    <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Leave the URL blank if you prefer manual or fallback status mode.') }}
                    </flux:text>
                </div>

                <div class="font-mono text-xs text-zinc-500 dark:text-zinc-400">
                    {{ __('Last Sync:') }}
                    <span class="font-semibold text-cyan-600 dark:text-cyan-400">
                        {{ $last_synced_human ?? __('Never') }}
                    </span>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input
                    wire:model="uptime_kuma_url"
                    :label="__('Uptime Kuma URL')"
                    type="url"
                    placeholder="http://host.docker.internal:3001"
                    description="Base URL to your Uptime Kuma instance (optional)."
                />

                <flux:input
                    wire:model="uptime_kuma_slug"
                    :label="__('Status Page Slug')"
                    type="text"
                    required
                    placeholder="status"
                    description="Public status page slug in Uptime Kuma."
                />
            </div>
        </div>
    </form>
</section>
