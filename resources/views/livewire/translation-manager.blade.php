<div class="fi-section rounded-xl bg-white shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
    {{-- Header with Filters --}}
    <div class="fi-section-header flex flex-col gap-3 p-6 sm:flex-row sm:items-center">
        <div class="grid flex-1 gap-y-1">
            <h3 class="fi-section-header-heading text-base font-semibold leading-6 text-gray-950 dark:text-white">
                Manage Translations
            </h3>
            <p class="fi-section-header-description text-sm text-gray-500 dark:text-gray-400">
                Live edit language files.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            {{-- Rebuild Frontend Button --}}
            @if($hasUnsavedChanges)
                <div class="flex items-center gap-2">
                    <div class="text-sm text-amber-600 dark:text-amber-400">
                        You have unsaved changes. Click "Rebuild Frontend" to apply them.
                    </div>
                    <button
                        wire:click="rebuildFrontend"
                        wire:loading.attr="disabled"
                        class="fi-btn inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 disabled:opacity-50 dark:bg-primary-500 dark:hover:bg-primary-400 dark:focus-visible:outline-primary-500"
                    >
                        <svg wire:loading.remove class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <svg wire:loading class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove>Rebuild Frontend</span>
                        <span wire:loading>Rebuilding...</span>
                    </button>
                </div>
            @endif
            {{-- Locale Filter --}}
            <div
                x-data="{
                    open: @entangle('localeDropdownOpen'),
                    get a11yAttributes() {
                        return {
                            'aria-expanded': this.open,
                            'aria-haspopup': 'listbox',
                        }
                    },
                }"
                @keydown.escape.stop="open = false"
                class="fi-fo-field-wrp w-full sm:w-48"
            >
                <div class="grid gap-y-2">
                    <label for="locale-button" class="fi-fo-field-wrp-label inline-flex items-center gap-x-3">
                        <span class="text-sm font-medium leading-6 text-gray-950 dark:text-white">
                            Locale
                        </span>
                    </label>
                    <div class="relative">
                        <button
                            type="button"
                            x-bind="a11yAttributes"
                            @click="open = !open"
                            id="locale-button"
                            class="fi-input-wrp flex w-full cursor-pointer rounded-lg shadow-sm ring-1 ring-inset ring-gray-950/10 transition duration-75 bg-white focus-within:ring-2 focus-within:ring-primary-600 dark:bg-white/5 dark:ring-white/20 dark:focus-within:ring-primary-500"
                        >
                            <div class="fi-input min-h-[2.25rem] w-full items-center inline-flex gap-2 whitespace-nowrap px-3 py-1.5">
                                <span class="text-sm text-gray-950 dark:text-white">
                                    @switch($locale)
                                        @case('en') English @break
                                        @case('et') Estonian @break
                                        @case('ru') Russian @break
                                    @endswitch
                                </span>
                            </div>
                            <div class="fi-input-wrp-end-ico-ctn flex items-center pe-3">
                                <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" /></svg>
                            </div>
                        </button>

                        <div
                            x-show="open"
                            x-transition
                            @click.away="open = false"
                            role="listbox"
                            class="fi-dropdown-panel absolute z-10 mt-2 w-full divide-y divide-gray-100 rounded-lg bg-white shadow-lg ring-1 ring-gray-950/5 dark:divide-gray-800 dark:bg-gray-900 dark:ring-white/20"
                        >
                            <div class="fi-dropdown-list p-1">
                                <button type="button" wire:click="setLocale('en')" role="option" class="fi-dropdown-list-item w-full text-left flex items-center gap-2 rounded-md px-3 py-2 text-sm transition-colors duration-75 hover:bg-gray-50 focus:bg-gray-50 dark:hover:bg-white/5 dark:focus:bg-white/5 @if($locale === 'en') bg-gray-50 dark:bg-white/5 @endif">
                                    <span class="fi-dropdown-list-item-label text-gray-700 dark:text-gray-200">English</span>
                                </button>
                                <button type="button" wire:click="setLocale('et')" role="option" class="fi-dropdown-list-item w-full text-left flex items-center gap-2 rounded-md px-3 py-2 text-sm transition-colors duration-75 hover:bg-gray-50 focus:bg-gray-50 dark:hover:bg-white/5 dark:focus:bg-white/5 @if($locale === 'et') bg-gray-50 dark:bg-white/5 @endif">
                                    <span class="fi-dropdown-list-item-label text-gray-700 dark:text-gray-200">Estonian</span>
                                </button>
                                <button type="button" wire:click="setLocale('ru')" role="option" class="fi-dropdown-list-item w-full text-left flex items-center gap-2 rounded-md px-3 py-2 text-sm transition-colors duration-75 hover:bg-gray-50 focus:bg-gray-50 dark:hover:bg-white/5 dark:focus:bg-white/5 @if($locale === 'ru') bg-gray-50 dark:bg-white/5 @endif">
                                    <span class="fi-dropdown-list-item-label text-gray-700 dark:text-gray-200">Russian</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Search Input --}}
            <div class="w-full sm:w-auto">
                <label for="search" class="sr-only">Search</label>
                <div class="fi-input-wrp flex rounded-lg shadow-sm ring-1 transition duration-75 bg-white ring-gray-950/10 focus-within:ring-2 focus-within:ring-primary-600 dark:bg-white/5 dark:ring-white/20 focus-within:focus:ring-primary-500">
                    <div class="fi-input-wrp-start-ico-ctn flex items-center pe-3 ps-3">
                        <svg class="fi-input-wrp-icon h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input
                        id="search"
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Search..."
                        class="fi-input block w-full border-none bg-transparent py-1.5 pe-3 ps-0 text-base text-gray-950 outline-none transition duration-75 placeholder:text-gray-400 dark:text-white dark:placeholder:text-gray-500"
                    >
                </div>
            </div>
        </div>
    </div>

    {{-- Loading Indicator --}}
    <div wire:loading.delay.longer class="w-full text-center p-6">
        <div class="flex justify-center items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <svg class="h-5 w-5 animate-spin text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Loading...</span>
        </div>
    </div>

    {{-- Table --}}
    <div wire:loading.remove class="fi-section-content">
        <div class="fi-ta-content overflow-x-auto">
            <table class="fi-ta-table w-full table-auto divide-y divide-gray-200 text-start dark:divide-white/5">
                <thead class="bg-gray-50 dark:bg-white/5">
                <tr>
                    <th class="fi-ta-header-cell px-6 py-3">
                        <span class="text-sm font-semibold text-gray-950 dark:text-white">Key</span>
                    </th>
                    <th class="fi-ta-header-cell px-6 py-3">
                        <span class="text-sm font-semibold text-gray-950 dark:text-white">Value</span>
                    </th>
                    <th class="fi-ta-header-cell relative w-px px-6 py-3">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-white/5 whitespace-nowrap">
                @forelse ($translations as $translation)
                    <tr wire:key="{{ $translation['id'] }}" class="fi-ta-row transition duration-75 hover:bg-gray-50 dark:hover:bg-white/5">
                        @if ($editingId === $translation['id'])
                            {{-- Editing State --}}
                            <td class="fi-ta-cell p-2 align-top">
                                {{-- Display the key as non-editable text --}}
                                <div class="fi-input min-h-[2.25rem] w-full items-center inline-flex px-3 py-1.5">
                                    <span class="text-sm font-mono text-gray-500 dark:text-gray-400">
                                        {{ $editingState['key'] }}
                                    </span>
                                </div>
                            </td>
                            <td class="fi-ta-cell p-2 align-top">
                                    <textarea
                                        wire:model="editingState.value"
                                        class="fi-input block w-full border-none bg-white py-1.5 text-base text-gray-950 transition duration-75 rounded-lg shadow-sm ring-1 ring-inset ring-gray-950/10 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:text-white dark:ring-white/20 dark:focus:ring-primary-500"
                                        rows="2"
                                    ></textarea>
                                @error('editingState.value') <div class="text-danger-600 dark:text-danger-400 text-sm mt-1">{{ $message }}</div> @enderror
                            </td>
                            <td class="fi-ta-cell p-2 align-top text-right">
                                <div class="flex items-center gap-4 justify-end">
                                    <button
                                        wire:click="save"
                                        wire:loading.attr="disabled"
                                        class="fi-btn-label text-sm font-semibold text-primary-600 hover:text-primary-500 dark:text-primary-500 dark:hover:text-primary-400"
                                    >
                                        Save
                                    </button>
                                    <button
                                        wire:click="cancelEdit"
                                        class="fi-btn-label text-sm font-semibold text-gray-700 hover:text-gray-600 dark:text-gray-400 dark:hover:text-gray-300"
                                    >
                                        Cancel
                                    </button>
                                </div>
                            </td>
                        @else
                            {{-- Normal Display State --}}
                            <td class="fi-ta-cell px-6 py-4">
                                <span class="text-sm font-mono text-gray-950 dark:text-white break-all">{{ $translation['key'] }}</span>
                            </td>
                            <td class="fi-ta-cell px-6 py-4">
                                <span class="text-sm text-gray-500 dark:text-gray-400 break-words">{{ $translation['value'] }}</span>
                            </td>
                            <td class="fi-ta-cell px-6 py-4 text-right">
                                <button
                                    wire:click="edit('{{ $translation['id'] }}')"
                                    class="fi-btn-label text-sm font-semibold text-primary-600 hover:text-primary-500 dark:text-primary-500 dark:hover:text-primary-400"
                                >
                                    Edit
                                </button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            <div class="fi-ta-empty-state px-6 py-12">
                                <div class="fi-ta-empty-state-content mx-auto grid max-w-lg justify-items-center text-center">
                                    <div class="fi-ta-empty-state-icon-ctn mb-4 rounded-full bg-gray-100 p-3 dark:bg-gray-500/20">
                                        <svg class="fi-ta-empty-state-icon h-6 w-6 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </div>
                                    <h4 class="fi-ta-empty-state-heading text-base font-semibold leading-6 text-gray-950 dark:text-white">
                                        No translations found
                                    </h4>
                                    <p class="fi-ta-empty-state-description text-sm text-gray-500 dark:text-gray-400">
                                        There are no records matching your current filters.
                                    </p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination Links --}}
    @if ($translations->hasPages())
        <div class="fi-section-footer p-6">
            {{ $translations->links() }}
        </div>
    @endif
</div>
