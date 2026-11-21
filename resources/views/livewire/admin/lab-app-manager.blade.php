<section class="mx-auto w-full max-w-6xl space-y-6">
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white/80 p-5 shadow-xs backdrop-blur-sm dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <div class="flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                <span class="inline-block size-2 rounded-full bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
                <span>01 // Lab Apps Manager</span>
            </div>
            <flux:heading size="xl" class="font-semibold tracking-tight">
                {{ __('Staging & Service Directory') }}
            </flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                {{ __('Manage public demos, client-private staging portals, and internal lab tools.') }}
            </flux:text>
        </div>

        <flux:button variant="primary" icon="plus" wire:click="openCreateModal">
            {{ __('Add App') }}
        </flux:button>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-cyan-500/20 dark:bg-[#0A0D16]/85">
            <div class="font-mono text-xs uppercase tracking-wider text-zinc-500 dark:text-cyan-400/80">{{ __('Total') }}</div>
            <div class="mt-1 font-mono text-2xl font-bold text-zinc-900 dark:text-white">{{ $this->metrics['total'] }}</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-emerald-500/20 dark:bg-[#0A0D16]/85">
            <div class="font-mono text-xs uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('Public') }}</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $this->metrics['public'] }}</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-amber-500/20 dark:bg-[#0A0D16]/85">
            <div class="font-mono text-xs uppercase tracking-wider text-amber-600 dark:text-amber-400">{{ __('Client Private') }}</div>
            <div class="mt-1 font-mono text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $this->metrics['client_private'] }}</div>
        </div>
        <div class="rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-zinc-700 dark:bg-[#0A0D16]/85">
            <div class="font-mono text-xs uppercase tracking-wider text-zinc-500 dark:text-zinc-400">{{ __('Internal') }}</div>
            <div class="mt-1 font-mono text-2xl font-bold text-zinc-700 dark:text-zinc-200">{{ $this->metrics['internal'] }}</div>
        </div>
    </div>

    <div class="flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80 sm:flex-row sm:items-center sm:justify-between">
        <div class="w-full sm:max-w-xs">
            <flux:input
                wire:model.live.debounce.250ms="search"
                icon="magnifying-glass"
                placeholder="Search app name or URL..."
                clearable
            />
        </div>

        <div class="w-full sm:w-56">
            <flux:select wire:model.live="categoryFilter" aria-label="Filter by category">
                <flux:select.option value="all">{{ __('All Categories') }}</flux:select.option>
                <flux:select.option value="public_demo">{{ __('Public Demo') }}</flux:select.option>
                <flux:select.option value="client_staging">{{ __('Client Staging') }}</flux:select.option>
                <flux:select.option value="internal_tool">{{ __('Lab Tool') }}</flux:select.option>
            </flux:select>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/85">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                <thead class="bg-zinc-50 font-mono text-xs uppercase tracking-wider text-zinc-500 dark:bg-[#06070B] dark:text-zinc-400">
                    <tr>
                        <th class="px-4 py-3 text-left">{{ __('#') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('App') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('URL') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('Category') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('Visibility') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('Status') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800/80">
                    @forelse ($this->apps as $app)
                        <tr wire:key="lab-app-{{ $app->id }}" class="transition hover:bg-zinc-50/70 dark:hover:bg-cyan-500/5">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $app->sort_order }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-zinc-900 dark:text-white">{{ $app->name }}</div>
                                @if (! empty($app->tech_stack))
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @foreach ($app->tech_stack as $tech)
                                            <span class="rounded bg-zinc-100 px-1.5 py-0.5 font-mono text-[11px] text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs">
                                <a href="{{ $app->url }}" target="_blank" rel="noopener noreferrer" class="text-cyan-600 hover:underline dark:text-cyan-400">
                                    {{ Str::limit($app->url, 40) }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-zinc-600 dark:text-zinc-300">
                                {{ $app->categoryLabel() }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if ($app->visibility === 'public')
                                    <span class="inline-flex items-center rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-0.5 font-mono text-xs text-emerald-700 dark:text-emerald-300">
                                        {{ __('Public') }}
                                    </span>
                                @elseif ($app->visibility === 'client_private')
                                    <span class="inline-flex items-center rounded-full border border-amber-500/30 bg-amber-500/10 px-2.5 py-0.5 font-mono text-xs text-amber-700 dark:text-amber-300">
                                        {{ __('Client Private') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-zinc-500/30 bg-zinc-500/10 px-2.5 py-0.5 font-mono text-xs text-zinc-700 dark:text-zinc-300">
                                        {{ __('Internal') }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $app->id }})"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-2.5 py-0.5 font-mono text-xs transition {{ $app->is_active ? 'bg-cyan-500/10 text-cyan-700 dark:text-cyan-300' : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' }}"
                                >
                                    <span class="size-1.5 rounded-full {{ $app->is_active ? 'bg-cyan-500' : 'bg-zinc-400' }}"></span>
                                    {{ $app->is_active ? __('Active') : __('Disabled') }}
                                </button>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <flux:button size="xs" variant="ghost" icon="chevron-up" wire:click="moveUp({{ $app->id }})" aria-label="Move up" />
                                    <flux:button size="xs" variant="ghost" icon="chevron-down" wire:click="moveDown({{ $app->id }})" aria-label="Move down" />
                                    <flux:button size="xs" variant="outline" icon="pencil-square" wire:click="openEditModal({{ $app->id }})" aria-label="Edit app" title="Edit" />
                                    <flux:button size="xs" variant="danger" icon="trash" wire:click="confirmDelete({{ $app->id }})" aria-label="Delete app" title="Delete" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                {{ __('No applications found. Click "Add App" to register your first staging or lab service.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->apps->hasPages())
            <div class="border-t border-zinc-200 px-4 py-3 dark:border-zinc-800">
                {{ $this->apps->links() }}
            </div>
        @endif
    </div>

    <flux:modal wire:model="showFormModal" class="w-full max-w-2xl">
        <form wire:submit="save" class="space-y-5">
            <div>
                <flux:heading size="lg">
                    {{ $editingId ? __('Edit Lab Application') : __('Add Lab Application') }}
                </flux:heading>
                <flux:text class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ __('Configure URL, visibility, and optional client access passcode.') }}
                </flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:input wire:model.live="name" :label="__('App Name')" required placeholder="Kilat AI" />
                <flux:input wire:model="slug" :label="__('Slug')" required placeholder="kilat" />
            </div>

            <flux:input wire:model="url" :label="__('Destination URL')" type="url" required placeholder="https://kilat.mylabcore.com/" />

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="category" :label="__('Category')">
                    <flux:select.option value="public_demo">{{ __('Public Demo') }}</flux:select.option>
                    <flux:select.option value="client_staging">{{ __('Client Staging') }}</flux:select.option>
                    <flux:select.option value="internal_tool">{{ __('Lab Tool') }}</flux:select.option>
                </flux:select>

                <flux:select wire:model.live="visibility" :label="__('Visibility')">
                    <flux:select.option value="public">{{ __('Public') }}</flux:select.option>
                    <flux:select.option value="client_private">{{ __('Client Private (Passcode)') }}</flux:select.option>
                    <flux:select.option value="internal">{{ __('Internal (Admin Only)') }}</flux:select.option>
                </flux:select>
            </div>

            @if ($visibility === 'client_private')
                <flux:input
                    wire:model="access_passcode"
                    :label="__('Access Passcode')"
                    type="password"
                    viewable
                    :required="! $hasExistingPasscode"
                    :placeholder="$hasExistingPasscode ? 'Leave blank to keep existing passcode' : 'Enter client access passcode'"
                    description="Stored securely as a hash. Required for visitors to unlock this staging URL."
                />
            @endif

            <flux:textarea wire:model="description" :label="__('Description')" rows="2" placeholder="Brief summary of this service..." />

            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <flux:label>{{ __('Tech Stack') }}</flux:label>
                    <a href="{{ route('admin.tech-stacks') }}" wire:navigate class="font-mono text-xs text-cyan-600 hover:underline dark:text-cyan-400">
                        {{ __('Manage Tech Stacks →') }}
                    </a>
                </div>

                @if ($this->availableTechStacks->isNotEmpty())
                    <div class="flex max-h-36 flex-wrap gap-1.5 overflow-y-auto rounded-lg border border-zinc-200 bg-zinc-50/70 p-2.5 dark:border-zinc-800 dark:bg-[#06070B]">
                        @foreach ($this->availableTechStacks as $stack)
                            @php
                                $selected = in_array($stack->name, $selectedTechStacks, true);
                            @endphp
                            <button
                                type="button"
                                wire:click="toggleTechStack('{{ addslashes($stack->name) }}')"
                                class="cursor-pointer rounded-md border px-2.5 py-1 font-mono text-xs transition {{ $selected ? 'border-cyan-500 bg-cyan-500/15 font-semibold text-cyan-700 dark:text-cyan-300' : 'border-zinc-200 bg-white text-zinc-600 hover:border-cyan-500/40 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300' }}"
                            >
                                {{ $stack->name }}
                            </button>
                        @endforeach
                    </div>
                @else
                    <flux:text class="text-xs text-zinc-500 dark:text-zinc-400">
                        {{ __('No tech stacks defined yet. Add them in Tech Stacks.') }}
                    </flux:text>
                @endif
            </div>

            <flux:input wire:model="sort_order" :label="__('Sort Order')" type="number" min="0" required />

            <div class="flex items-center justify-between gap-4 pt-1">
                <flux:checkbox wire:model="is_active" :label="__('Active (visible according to visibility rule)')" />
            </div>

            <div class="flex justify-end gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-800">
                <flux:button type="button" variant="ghost" wire:click="$set('showFormModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? __('Update App') : __('Save App') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="w-full max-w-md">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Delete Application') }}</flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-300">
                {{ __('Are you sure you want to delete') }}
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $deletingName }}</span>?
                {{ __('This permanently removes the application entry and any associated uptime snapshot history.') }}
            </flux:text>

            <div class="flex justify-end gap-2 pt-2">
                <flux:button type="button" variant="ghost" wire:click="$set('showDeleteModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button type="button" variant="danger" wire:click="delete">
                    {{ __('Confirm Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
</section>
