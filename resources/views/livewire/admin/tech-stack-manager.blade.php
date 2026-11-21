<section class="mx-auto w-full max-w-5xl space-y-6">
    <div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-white/80 p-5 shadow-xs backdrop-blur-sm dark:border-cyan-500/20 dark:bg-[#0A0D16]/90 sm:flex-row sm:items-center sm:justify-between">
        <div class="space-y-1">
            <div class="flex items-center gap-2 font-mono text-xs uppercase tracking-widest text-cyan-600 dark:text-cyan-400">
                <span class="inline-block size-2 rounded-full bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
                <span>02 // Tech Stacks</span>
            </div>
            <flux:heading size="xl" class="font-semibold tracking-tight">
                {{ __('Tech Stack & Skills Catalog') }}
            </flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-400">
                {{ __('Manage reusable tech stack tags selectable when creating or editing lab applications.') }}
            </flux:text>
        </div>

        <flux:button variant="primary" icon="plus" wire:click="openCreateModal">
            {{ __('Add Tech Stack') }}
        </flux:button>
    </div>

    <div class="flex flex-col gap-3 rounded-xl border border-zinc-200 bg-white p-4 shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/80 sm:flex-row sm:items-center sm:justify-between">
        <div class="w-full sm:max-w-xs">
            <flux:input
                wire:model.live.debounce.250ms="search"
                icon="magnifying-glass"
                placeholder="Search tech stack..."
                clearable
            />
        </div>

        <div class="w-full sm:w-56">
            <flux:select wire:model.live="categoryFilter" aria-label="Filter by category">
                <flux:select.option value="all">{{ __('All Categories') }}</flux:select.option>
                <flux:select.option value="backend">{{ __('Backend') }}</flux:select.option>
                <flux:select.option value="frontend">{{ __('Frontend') }}</flux:select.option>
                <flux:select.option value="database">{{ __('Database') }}</flux:select.option>
                <flux:select.option value="devops_tools">{{ __('DevOps & Tools') }}</flux:select.option>
            </flux:select>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-xs dark:border-zinc-800 dark:bg-[#0A0D16]/85">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                <thead class="bg-zinc-50 font-mono text-xs uppercase tracking-wider text-zinc-500 dark:bg-[#06070B] dark:text-zinc-400">
                    <tr>
                        <th class="px-4 py-3 text-left">{{ __('#') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('Name') }}</th>
                        <th class="px-4 py-3 text-left">{{ __('Category') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800/80">
                    @forelse ($this->stacks as $stack)
                        <tr wire:key="tech-stack-{{ $stack->id }}" class="transition hover:bg-zinc-50/70 dark:hover:bg-cyan-500/5">
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $stack->sort_order }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-zinc-900 dark:text-white">
                                {{ $stack->name }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-cyan-600 dark:text-cyan-400">
                                {{ $stack->categoryLabel() }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <flux:button size="xs" variant="ghost" icon="chevron-up" wire:click="moveUp({{ $stack->id }})" aria-label="Move up" />
                                    <flux:button size="xs" variant="ghost" icon="chevron-down" wire:click="moveDown({{ $stack->id }})" aria-label="Move down" />
                                    <flux:button size="xs" variant="outline" icon="pencil-square" wire:click="openEditModal({{ $stack->id }})" aria-label="Edit tech stack" title="Edit" />
                                    <flux:button size="xs" variant="danger" icon="trash" wire:click="confirmDelete({{ $stack->id }})" aria-label="Delete tech stack" title="Delete" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-sm text-zinc-500 dark:text-zinc-400">
                                {{ __('No tech stacks found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($this->stacks->hasPages())
            <div class="border-t border-zinc-200 px-4 py-3 dark:border-zinc-800">
                {{ $this->stacks->links() }}
            </div>
        @endif
    </div>

    <flux:modal wire:model="showFormModal" class="w-full max-w-md">
        <form wire:submit="save" class="space-y-4">
            <flux:heading size="lg">
                {{ $editingId ? __('Edit Tech Stack') : __('Add Tech Stack') }}
            </flux:heading>

            <flux:input wire:model="name" :label="__('Name')" required placeholder="Laravel" />

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:select wire:model="category" :label="__('Category')">
                    <flux:select.option value="backend">{{ __('Backend') }}</flux:select.option>
                    <flux:select.option value="frontend">{{ __('Frontend') }}</flux:select.option>
                    <flux:select.option value="database">{{ __('Database') }}</flux:select.option>
                    <flux:select.option value="devops_tools">{{ __('DevOps & Tools') }}</flux:select.option>
                </flux:select>

                <flux:input wire:model="sort_order" :label="__('Sort Order')" type="number" min="0" required />
            </div>

            <div class="flex justify-end gap-2 border-t border-zinc-200 pt-4 dark:border-zinc-800">
                <flux:button type="button" variant="ghost" wire:click="$set('showFormModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? __('Update') : __('Save') }}
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="w-full max-w-md">
        <div class="space-y-4">
            <flux:heading size="lg">{{ __('Delete Tech Stack') }}</flux:heading>
            <flux:text class="text-sm text-zinc-600 dark:text-zinc-300">
                {{ __('Are you sure you want to delete') }}
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $deletingName }}</span>?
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
