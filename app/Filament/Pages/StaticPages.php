<?php

namespace App\Filament\Pages;

use App\Models\Language;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use App\Models\Page as PageModel;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class StaticPages extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationGroup = 'Settings';
    protected static string $view = 'filament.pages.static-pages';

    public array $data = [];

    protected static array $pages;

    public Collection $languages;

    public function getTitle(): string | Htmlable
    {
        return 'Edit Static Pages';
    }

    private static function getPages(): array
    {
        self::$pages = PageModel::all()
            ->sortBy('position')
            ->map(fn ($page) => [
                'slug' => $page->slug,
                'title' => $page->title,
                'label' => $page->label,
                'subtitle' => $page->subtitle,
                'content' => $page->content,
                'show_in_footer' => $page->show_in_footer,
                'show_in_app' => $page->show_in_app,
            ])
            ->toArray();

        return self::$pages;
    }

    public function mount(): void
    {
        $this->form->fill(['pages' => self::getPages()]);
    }

    public function form(Form $form): Form
    {
        $this->languages = Language::all();

        return $form->schema(
            [
                Repeater::make('pages')->schema(
                    [
                        TextInput::make('slug')->label('Enter Page slug')
                            ->placeholder('privacy-policy')->live(onBlur: true)->required(),
                        Grid::make(2)->schema(
                            [
                                Toggle::make('show_in_app')->label('Show In App?')
                                    ->onColor('success')->offColor('danger')
                                    ->onIcon('heroicon-o-check-circle')->offIcon('heroicon-o-x-circle')->live(onBlur: true),
                                Toggle::make('show_in_footer')->label('Show In Footer?')
                                    ->onColor('success')->offColor('danger')
                                    ->onIcon('heroicon-o-check-circle')->offIcon('heroicon-o-x-circle')->live(onBlur: true),
                            ]
                        ),
                        $this->getTranslatableTextInput(
                            'label',
                            'Enter Page Label',
                            'Privacy Policy'
                        ),
                        $this->getTranslatableTextInput(
                            'title',
                            'Enter Page Title',
                            'privacy policy'
                        ),
                        $this->getTranslatableTextInput(
                            'subtitle',
                            'Enter Page SubTitle',
                            'Learn how we collect data...'
                        ),
                        $this->getTranslatableRichEditor(
                            'content',
                            'Enter Page content',
                            'Learn how we collect data...'
                        ),
                    ]
                )->grid(1)->collapsible()->cloneable()->required()
                    ->itemLabel(fn (array $state): ?string => $state['slug'] ?? null)
                    ->deleteAction(fn (Action $action) => $action->requiresConfirmation())
            ]
        )->statePath('data');
    }

    private function getTranslatableTextInput(string $name, string $label, string $placeholder): Grid
    {
        $inputs = [];
        foreach ($this->languages as $language)
        {
            $inputs[] = TextInput::make("{$name}.{$language->key}")
                ->label("{$label} ({$language->key})")
                ->placeholder($placeholder)
                ->live(onBlur: true);
        }

        return Grid::make(3)->schema($inputs);
    }

    private function getTranslatableRichEditor(string $name, string $label, string $placeholder): Grid
    {
        $inputs = [];
        foreach ($this->languages as $language)
        {
            $inputs[] = RichEditor::make("{$name}.{$language->key}")
                ->label("{$label} ({$language->key})")
                ->placeholder($placeholder)
                ->fileAttachmentsDisk('public')
                ->live(onBlur: true);
        }

        return Grid::make(3)->schema($inputs);
    }

    public function updated(string $name, mixed $value): void
    {
//        dd($name, $value);
//        $this->save();
    }

    public function save(): void
    {
        $submittedPages = $this->data['pages'] ?? [];

        // Collect slugs from form state
        $submittedSlugs = collect($submittedPages)->pluck('slug')->filter()->all();

        // Delete pages from DB that are not in form state
        PageModel::whereNotIn('slug', $submittedSlugs)->delete();

        $i = 1;
        foreach ($submittedPages as $pageData)
        {
            if (empty($pageData['slug']))
                continue;

            PageModel::updateOrCreate(
                ['slug' => $pageData['slug']],
                [
                    'title' => $pageData['title'],
                    'label' => $pageData['label'],
                    'subtitle' => $pageData['subtitle'],
                    'content' => $pageData['content'],
                    'position' => $i++,
                    'show_in_app' => $pageData['show_in_app'],
                    'show_in_footer' => $pageData['show_in_footer']
                ]
            );
        }

        Notification::make()->title('Pages Saved Successfully!')->success()->send();
    }

    protected function onValidationError(ValidationException $exception): void
    {
        Notification::make()
            ->title($exception->getMessage())
            ->danger()
            ->send();
    }
}
