<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\TechStack;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Tech Stacks')]
class TechStackManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = 'all';

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingId = null;

    public ?int $deletingId = null;

    public string $deletingName = '';

    public string $name = '';

    public string $category = 'backend';

    public int $sort_order = 0;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->sort_order = ((int) TechStack::query()->max('sort_order')) + 1;
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $stack = TechStack::query()->findOrFail($id);

        $this->resetValidation();
        $this->editingId = $stack->id;
        $this->name = $stack->name;
        $this->category = $stack->category;
        $this->sort_order = $stack->sort_order;
        $this->showFormModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:80',
                Rule::unique(TechStack::class, 'name')->ignore($this->editingId),
            ],
            'category' => ['required', Rule::in(['backend', 'frontend', 'database', 'devops_tools'])],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        if ($this->editingId !== null) {
            TechStack::query()->findOrFail($this->editingId)->update($validated);
            $message = 'Tech stack updated.';
        } else {
            TechStack::query()->create($validated);
            $message = 'Tech stack added.';
        }

        $this->showFormModal = false;
        $this->resetForm();

        Flux::toast(
            heading: 'Saved',
            text: $message,
            variant: 'success',
        );
    }

    public function moveUp(int $id): void
    {
        $this->swapOrder($id, -1);
    }

    public function moveDown(int $id): void
    {
        $this->swapOrder($id, 1);
    }

    public function confirmDelete(int $id): void
    {
        $stack = TechStack::query()->findOrFail($id);

        $this->deletingId = $stack->id;
        $this->deletingName = $stack->name;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        if ($this->deletingId !== null) {
            TechStack::query()->findOrFail($this->deletingId)->delete();
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingName = '';

        Flux::toast(
            heading: 'Deleted',
            text: 'Tech stack removed.',
            variant: 'success',
        );
    }

    /**
     * @return LengthAwarePaginator<int, TechStack>
     */
    #[Computed]
    public function stacks(): LengthAwarePaginator
    {
        return TechStack::query()
            ->when($this->categoryFilter !== 'all', function ($query): void {
                $query->where('category', $this->categoryFilter);
            })
            ->when(filled($this->search), function ($query): void {
                $query->where('name', 'like', '%'.trim($this->search).'%');
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);
    }

    public function render(): View
    {
        return view('livewire.admin.tech-stack-manager');
    }

    private function swapOrder(int $id, int $direction): void
    {
        $ordered = TechStack::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $ordered->search(static fn (TechStack $item): bool => $item->id === $id);

        if ($index === false) {
            return;
        }

        $targetIndex = $index + $direction;

        if ($targetIndex < 0 || $targetIndex >= $ordered->count()) {
            return;
        }

        foreach ($ordered as $position => $item) {
            $newOrder = $position + 1;
            if ($position === $index) {
                $newOrder = $targetIndex + 1;
            } elseif ($position === $targetIndex) {
                $newOrder = $index + 1;
            }

            if ($item->sort_order !== $newOrder) {
                $item->update(['sort_order' => $newOrder]);
            }
        }
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->editingId = null;
        $this->name = '';
        $this->category = 'backend';
        $this->sort_order = 0;
    }
}
