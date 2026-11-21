<section class="mx-auto w-full max-w-4xl space-y-6">
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white/80 p-5 shadow-xs backdrop-blur-sm dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <div class="flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                <span class="inline-block size-2 rounded-full bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
                <span>03 // Lab Settings</span>
            </div>
            <flux:heading size="xl" class="font-semibold tracking-tight">
                {{ __('Portal & Health Check Configuration') }}
            </flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                {{ __('Manage public branding, logo/favicon, and built-in HTTP service health checks.') }}
            </flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button
                type="button"
                variant="outline"
                icon="arrow-path"
                wire:click="checkHealthNow"
                wire:loading.attr="disabled"
                wire:target="checkHealthNow"
            >
                <span wire:loading.remove wire:target="checkHealthNow">{{ __('Check Health Now') }}</span>
                <span wire:loading wire:target="checkHealthNow">{{ __('Checking...') }}</span>
            </flux:button>

            <flux:button
                type="submit"
                form="lab-settings-form"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="save, logoUpload, faviconUpload"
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
                        {{ __('Displayed in the public lab header and browser page title.') }}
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
            <div class="mb-5 border-b border-zinc-200 pb-3 dark:border-zinc-800">
                <flux:heading size="lg">{{ __('Logo & Favicon') }}</flux:heading>
                <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                    {{ __('Upload a custom sidebar/portal logo (PNG, JPG, WebP, SVG) and browser favicon (PNG, ICO, SVG, WebP).') }}
                </flux:text>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/70 p-4 dark:border-zinc-800 dark:bg-[#06070B]">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                            {{ __('Sidebar & Portal Logo') }}
                        </span>
                        @if ($currentLogoUrl)
                            <flux:button type="button" size="xs" variant="danger" wire:click="removeLogo">
                                {{ __('Reset') }}
                            </flux:button>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-cyan-500/30 bg-cyan-500/10 text-cyan-600 dark:text-cyan-400">
                            @if ($logoUpload && str_starts_with((string) $logoUpload->getMimeType(), 'image/'))
                                <img src="{{ $logoUpload->temporaryUrl() }}" alt="Logo preview" class="size-full object-cover" />
                            @elseif ($currentLogoUrl)
                                <img src="{{ $currentLogoUrl }}" alt="Current logo" class="size-full object-cover" />
                            @else
                                <x-app-logo-icon class="size-7" />
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <input
                                type="file"
                                wire:model="logoUpload"
                                accept=".png,.jpg,.jpeg,.webp,.svg"
                                class="block w-full text-xs text-zinc-600 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-cyan-500/15 file:px-3 file:py-1.5 file:font-mono file:text-xs file:font-semibold file:text-cyan-700 hover:file:bg-cyan-500/25 dark:text-zinc-400 dark:file:text-cyan-300"
                            />
                            <div class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400">
                                {{ __('Max 2MB. Click Save Settings to apply.') }}
                            </div>
                            @error('logoUpload')
                                <div class="mt-1 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/70 p-4 dark:border-zinc-800 dark:bg-[#06070B]">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-semibold uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                            {{ __('Browser Favicon') }}
                        </span>
                        @if ($hasCustomFavicon)
                            <flux:button type="button" size="xs" variant="danger" wire:click="removeFavicon">
                                {{ __('Reset') }}
                            </flux:button>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-zinc-300 bg-[#06070B] p-1.5 dark:border-zinc-700">
                            @if ($faviconUpload && str_starts_with((string) $faviconUpload->getMimeType(), 'image/'))
                                <img src="{{ $faviconUpload->temporaryUrl() }}" alt="Favicon preview" class="size-full object-contain" />
                            @else
                                <img src="{{ $currentFaviconUrl }}" alt="Current favicon" class="size-full object-contain" />
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <input
                                type="file"
                                wire:model="faviconUpload"
                                accept=".png,.ico,.svg,.webp"
                                class="block w-full text-xs text-zinc-600 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-cyan-500/15 file:px-3 file:py-1.5 file:font-mono file:text-xs file:font-semibold file:text-cyan-700 hover:file:bg-cyan-500/25 dark:text-zinc-400 dark:file:text-cyan-300"
                            />
                            <div class="mt-1 text-[11px] text-zinc-500 dark:text-zinc-400">
                                {{ __('Max 1MB (.svg, .png, .ico). Click Save Settings to apply.') }}
                            </div>
                            @error('faviconUpload')
                                <div class="mt-1 text-xs text-rose-500">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <flux:heading size="lg">{{ __('Built-in HTTP Health Check') }}</flux:heading>
                    <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('Automated checks run every 5 minutes via Laravel Scheduler (lab:check-health).') }}
                    </flux:text>
                </div>

                <div class="font-mono text-xs text-zinc-500 dark:text-zinc-400">
                    {{ __('Last Check:') }}
                    <span class="font-semibold text-cyan-600 dark:text-cyan-400">
                        {{ $last_synced_human ?? __('Never') }}
                    </span>
                </div>
            </div>
        </div>
    </form>
</section>
