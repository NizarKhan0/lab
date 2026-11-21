<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Models\LabApp;
use App\Models\TechStack;
use Flux\Flux;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Lab Apps Manager')]
class LabAppManager extends Component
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

    public string $slug = '';

    public string $url = '';

    public string $category = 'public_demo';

    public string $visibility = 'public';

    public string $access_passcode = '';

    public ?string $description = null;

    /**
     * @var array<int, string>
     */
    public array $selectedTechStacks = [];

    public int $sort_order = 0;

    public bool $is_active = true;

    public bool $hasExistingPasscode = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    /**
     * Auto-generate slug from name when creating a new app.
     */
    public function updatedName(string $value): void
    {
        if ($this->editingId === null) {
            $this->slug = Str::slug($value);
        }
    }

    /**
     * Open the modal to create a new lab app.
     */
    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->sort_order = ((int) LabApp::query()->max('sort_order')) + 1;
        $this->showFormModal = true;
    }

    /**
     * Open the modal to edit an existing lab app.
     */
    public function openEditModal(int $id): void
    {
        $app = LabApp::query()->findOrFail($id);

        $this->resetValidation();
        $this->editingId = $app->id;
        $this->name = $app->name;
        $this->slug = $app->slug;
        $this->url = $app->url;
        $this->category = $app->category;
        $this->visibility = $app->visibility;
        $this->access_passcode = '';
        $this->hasExistingPasscode = filled($app->access_passcode);
        $this->description = $app->description;
        $this->selectedTechStacks = array_values($app->tech_stack ?? []);
        $this->sort_order = $app->sort_order;
        $this->is_active = $app->is_active;
        $this->showFormModal = true;
    }

    /**
     * Create or update a lab app record.
     */
    public function save(): void
    {
        $requiresPasscode = $this->visibility === 'client_private' && ! $this->hasExistingPasscode;

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:80',
                'alpha_dash',
                Rule::unique(LabApp::class, 'slug')->ignore($this->editingId),
            ],
            'url' => ['required', 'url', 'max:255'],
            'category' => ['required', Rule::in(['public_demo', 'client_staging', 'internal_tool'])],
            'visibility' => ['required', Rule::in(['public', 'client_private', 'internal'])],
            'access_passcode' => [
                Rule::requiredIf($requiresPasscode),
                'nullable',
                'string',
                'max:100',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'selectedTechStacks' => ['array'],
            'selectedTechStacks.*' => ['string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ]);

        $techStack = array_values(array_unique(array_filter(array_map(
            static fn (string $item): string => trim($item),
            $validated['selectedTechStacks'] ?? [],
        ))));

        $payload = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'url' => $validated['url'],
            'category' => $validated['category'],
            'visibility' => $validated['visibility'],
            'description' => $validated['description'],
            'tech_stack' => $techStack !== [] ? $techStack : null,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => (bool) $validated['is_active'],
        ];

        if ($validated['visibility'] !== 'client_private') {
            $payload['access_passcode'] = null;
        } elseif (filled($validated['access_passcode'])) {
            $payload['access_passcode'] = Hash::make((string) $validated['access_passcode']);
        }

        if ($this->editingId !== null) {
            LabApp::query()->findOrFail($this->editingId)->update($payload);
            $toastText = 'Application updated successfully.';
        } else {
            LabApp::query()->create($payload);
            $toastText = 'Application added to directory.';
        }

        $this->showFormModal = false;
        $this->resetForm();

        Flux::toast(
            heading: 'Saved',
            text: $toastText,
            variant: 'success',
        );
    }

    /**
     * Move an application one position up in display order.
     */
    public function moveUp(int $id): void
    {
        $this->swapOrder($id, -1);
    }

    /**
     * Move an application one position down in display order.
     */
    public function moveDown(int $id): void
    {
        $this->swapOrder($id, 1);
    }

    /**
     * Toggle active status for an application.
     */
    public function toggleActive(int $id): void
    {
        $app = LabApp::query()->findOrFail($id);
        $app->update(['is_active' => ! $app->is_active]);
    }

    /**
     * Open the delete confirmation modal.
     */
    public function confirmDelete(int $id): void
    {
        $app = LabApp::query()->findOrFail($id);

        $this->deletingId = $app->id;
        $this->deletingName = $app->name;
        $this->showDeleteModal = true;
    }

    /**
     * Delete the selected application.
     */
    public function delete(): void
    {
        if ($this->deletingId !== null) {
            LabApp::query()->findOrFail($this->deletingId)->delete();
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingName = '';

        Flux::toast(
            heading: 'Deleted',
            text: 'Application removed from the lab directory.',
            variant: 'success',
        );
    }

    /**
     * Toggle a tech stack tag on the active form.
     */
    public function toggleTechStack(string $name): void
    {
        if (in_array($name, $this->selectedTechStacks, true)) {
            $this->selectedTechStacks = array_values(array_diff($this->selectedTechStacks, [$name]));

            return;
        }

        $this->selectedTechStacks[] = $name;
    }

    /**
     * @return Collection<int, TechStack>
     */
    #[Computed]
    public function availableTechStacks(): Collection
    {
        return TechStack::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return LengthAwarePaginator<int, LabApp>
     */
    #[Computed]
    public function apps(): LengthAwarePaginator
    {
        return LabApp::query()
            ->when($this->categoryFilter !== 'all', function ($query): void {
                $query->where('category', $this->categoryFilter);
            })
            ->when(filled($this->search), function ($query): void {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($subQuery) use ($term): void {
                    $subQuery->where('name', 'like', $term)
                        ->orWhere('url', 'like', $term)
                        ->orWhere('slug', 'like', $term);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10);
    }

    /**
     * @return array{total: int, public: int, client_private: int, internal: int}
     */
    #[Computed]
    public function metrics(): array
    {
        return [
            'total' => LabApp::query()->count(),
            'public' => LabApp::query()->where('visibility', 'public')->count(),
            'client_private' => LabApp::query()->where('visibility', 'client_private')->count(),
            'internal' => LabApp::query()->where('visibility', 'internal')->count(),
        ];
    }

    public function render(): View
    {
        return view('livewire.admin.lab-app-manager');
    }

    private function swapOrder(int $id, int $direction): void
    {
        $ordered = LabApp::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $index = $ordered->search(static fn (LabApp $item): bool => $item->id === $id);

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
        $this->slug = '';
        $this->url = '';
        $this->category = 'public_demo';
        $this->visibility = 'public';
        $this->access_passcode = '';
        $this->hasExistingPasscode = false;
        $this->description = null;
        $this->selectedTechStacks = [];
        $this->sort_order = 0;
        $this->is_active = true;
    }
}
