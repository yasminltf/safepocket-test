<?php

namespace App\Livewire;

use App\Services\TranslationRepository;
use Filament\Notifications\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Livewire\WithPagination;

class TranslationManager extends Component
{
    use WithPagination;

    // State properties bound to the view
    public string $locale = 'en';
    public string $search = '';

    // Properties for handling the inline editing
    public ?string $editingId = null;
    public array $editingState = [];

    public bool $localeDropdownOpen = false;
    public bool $hasUnsavedChanges = false;

    // The repository will be injected
    protected TranslationRepository $repository;

    // Validation rules for the editing form
    protected function rules(): array
    {
        return [
            'editingState.value' => 'required|string',
        ];
    }

    // Custom validation messages
    protected array $validationAttributes = [
        'editingState.value' => 'value',
    ];

    /**
     * Use Livewire's boot method for dependency injection.
     * This is more reliable than the constructor for Livewire components.
     */
    public function boot(TranslationRepository $repository): void
    {
        $this->repository = $repository;
    }

    public function setLocale(string $locale): void
    {
        $this->locale = $locale;
        $this->localeDropdownOpen = false; // Close the dropdown after selection
        $this->resetPage();
        $this->cancelEdit();
    }

    /**
     * When the locale is changed, reset pagination to the first page.
     */
    public function updatedLocale(): void
    {
        $this->resetPage();
        $this->cancelEdit(); // Also cancel any active edit
    }

    /**
     * When the search term is changed, reset pagination.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Set the component's state to "editing" for a specific record.
     *
     * @param string $id The dot-notation key of the translation to edit.
     */
    public function edit(string $id): void
    {
        // Cancel any other edit that might be active
        $this->cancelEdit();

        $this->editingId = $id;
        $this->editingState = $this->repository->find($this->locale, $id);
    }

    /**
     * Reset the editing state, hiding the inline form.
     */
    public function cancelEdit(): void
    {
        $this->reset('editingId', 'editingState');
    }

    /**
     * Validate the new data and pass it to the repository to save.
     */
    public function save(): void
    {
        $this->validate();

        $this->repository->update(
            $this->locale,
            $this->editingId, // The original key
            $this->editingState['value'] // Just the new value string
        );

        $this->cancelEdit(); // Exit editing mode
        $this->hasUnsavedChanges = true;

        // Send a success notification to the Filament panel
        Notification::make()
            ->title('Translation saved successfully')
            ->body('Click "Rebuild Frontend" to apply changes to the website.')
            ->success()
            ->send();
    }

    /**
     * Rebuild frontend assets to reflect translation changes.
     */
    public function rebuildFrontend(): void
    {
        try {
            \Artisan::call('frontend:rebuild');

            $this->hasUnsavedChanges = false;

            Notification::make()
                ->title('Frontend Rebuilt Successfully')
                ->body('Translation changes are now live on the website.')
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Rebuild Failed')
                ->body('Error: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    /**
     * Render the component view with paginated data.
     */
    public function render()
    {
        // 1. Get the full collection of filtered/searched records
        $allRecords = $this->repository->get($this->locale, $this->search);

        $perPage = 15;

        // 2. Manually create a paginator instance for the collection
        $paginatedRecords = new LengthAwarePaginator(
            $allRecords->forPage($this->getPage(), $perPage),
            $allRecords->count(),
            $perPage,
            $this->getPage()
        );

        // 3. Set the path for the pagination links to the current URL. THIS IS THE FIX.
        $paginatedRecords->withPath(request()->url());

        return view('livewire.translation-manager', [
            'translations' => $paginatedRecords,
        ]);
    }
}
