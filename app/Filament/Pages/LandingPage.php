<?php

namespace App\Filament\Pages;

use App\Models\LandingPageSetting;
use App\Models\Language;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class LandingPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Settings';
    protected static string  $view            = 'filament.pages.manage-landing-page';

    public ?array                        $data     = [];
    protected static ?LandingPageSetting $settings = null;
    public Collection                    $languages;

    public function getTitle(): string|Htmlable
    {
        return 'Manage Landing Page';
    }

    protected function getSettings(): LandingPageSetting
    {
        return static::$settings ??= LandingPageSetting::firstOrCreate(['id' => 1]);
    }

    public function mount(): void
    {
        $this->form->fill($this->getSettings()->attributesToArray());
    }

    public function form(Form $form): Form
    {
        $this->languages = Language::all();

        return $form
            ->schema([
                Tabs::make('Content Sections')
                    ->tabs([
                        Tabs\Tab::make('Hero Section')->icon('heroicon-o-photo')->schema($this->getHeroSectionSchema()),
                        Tabs\Tab::make('Transaction Path')->icon('heroicon-o-arrows-right-left')->schema($this->getTransactionPathSchema()),
                        Tabs\Tab::make('Payment Methods')->icon('heroicon-o-credit-card')->schema($this->getPaymentMethodsSchema()),
                        Tabs\Tab::make('Features')->icon('heroicon-o-sparkles')->schema($this->getFeaturesSchema()),
                        Tabs\Tab::make('FAQ')->icon('heroicon-o-question-mark-circle')->schema($this->getFaqSchema()),
                        Tabs\Tab::make('Contact Us')->icon('heroicon-o-phone')->schema($this->getContactSchema()),
                        Tabs\Tab::make('Footer')->icon('heroicon-o-computer-desktop')->schema($this->getFooterSchema()),
                    ])->columnSpanFull(),
            ])
            ->statePath('data')
            ->model($this->getSettings());
    }

    public function save(): void
    {
        // 1. Get the original, complete data from the database.
        $originalData = $this->getSettings()->toArray();

        // 2. Get the current state from the form.
        $newData = $this->form->getState();

        // 3. This recursive function merges the new data onto the original data.
        $deepMerge = function ($original, $new) use (&$deepMerge) {
            // Guard against data type corruption from the database.
            if (!is_array($original)) {
                // If the original data isn't an array (e.g., a string), it cannot be merged into.
                // The new data should win completely to "heal" the data structure.
                return $new;
            }

            // If the new data is not an array, it's a final value (like a string or null)
            // and should replace the original.
            if (!is_array($new)) {
                return $new;
            }

            $merged   = $original;
            $fileKeys = ['icon', 'file'];

            foreach ($new as $key => $newValue) {
                // If the key exists in both and is an array, we recurse.
                if (isset($original[$key]) && is_array($original[$key]) && is_array($newValue)) {
                    $merged[$key] = $deepMerge($original[$key], $newValue);
                } // This is the condition for all non-array fields.
                elseif (!in_array($key, $fileKeys) || $newValue !== null) {
                    $merged[$key] = $newValue;
                }
            }

            // Handle repeater deletions:
            // If the original was a numerically indexed array (a repeater),
            // ensure the merged result doesn't contain more items than the new data.
            // This prunes deleted items that were left over from the original.
            if (array_keys($original) === range(0, count($original) - 1)) {
                $merged = array_intersect_key($merged, $new);
            }

            return $merged;
        };

        // 4. Run the merge to get the final, complete data.
        $finalData = $deepMerge($originalData, $newData);

        // 5. Save the final, merged data to the database.
        $this->getSettings()->update($finalData);

        Notification::make()->title('Settings Saved')->success()->send();
    }

    /**
     * Helper methods for generating form components
     */

    private function getTranslatableTextInput(string $name, string $label): Grid
    {
        $placeholder = 'Enter value';

        $inputs = [];
        foreach ($this->languages as $language) {
            $inputs[] = TextInput::make("{$name}.{$language->key}")
                ->label("{$label} ({$language->key})")
                ->placeholder($placeholder)
                ->live(onBlur: true);
        }

        return Grid::make(3)->schema($inputs);
    }

    private function getTranslatableTextarea(string $name, string $label): Grid
    {
        $placeholder = 'Enter value';

        $inputs = [];
        foreach ($this->languages as $language) {
            $inputs[] = Textarea::make("{$name}.{$language->key}")
                ->label("{$label} ({$language->key})")
                ->placeholder($placeholder)
                ->live(onBlur: true)
                ->autosize();
        }

        return Grid::make(3)->schema($inputs);
    }

    private function getTranslatableMedia(string $name, string $label): Grid
    {

        $inputs = [];
        foreach ($this->languages as $language) {
            $inputs[] = FileUpload::make("{$name}.{$language->key}")
                ->label("{$label} ({$language->key})")
                ->acceptedFileTypes(['image/*', 'video/*'])
                ->live(onBlur: true)
                ->maxSize(30 * 1024) // 30 MB
                ->disk('public');
        }

        return Grid::make(3)->schema($inputs);
    }

    /**
     * Schema definitions for each section
     */

    protected function getHeroSectionSchema(): array
    {
        return [
            $this->getTranslatableTextInput('hero_section.section_title', 'Section Title'),
            $this->getTranslatableTextInput('hero_section.section_subtitle', 'Section Subtitle'),
            $this->getTranslatableTextarea('hero_section.section_description', 'Section Description'),
            Repeater::make('hero_section.slides')
                ->schema([
                    FileUpload::make('icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('title', 'Slide Title'),
                    $this->getTranslatableTextarea('description', 'Slide Description'),
                ])->grid(1)->collapsible()->cloneable()
                ->itemLabel(fn(array $state): ?string => $state['title']['en'] ?? null),
        ];
    }

    protected function getTransactionPathSchema(): array
    {
        return [
            $this->getTranslatableTextInput('transaction_section.section_title', 'Section Title'),
            $this->getTranslatableTextarea('transaction_section.section_description', 'Section Description'),
            Fieldset::make('Content Boxes')->schema([
                Grid::make(5)->schema(
                    collect(range(0, 4))->map(fn(int $i) => Fieldset::make('Box ' . ($i + 1))->schema([
                        FileUpload::make("transaction_section.boxes.{$i}.icon")->label('Icon')->image()->disk('public')->live(onBlur: true),
                        $this->getTranslatableTextInput("transaction_section.boxes.{$i}.title", 'Title'),
                        $this->getTranslatableTextarea("transaction_section.boxes.{$i}.description", 'Description'),
                    ])
                    )->all()
                )
            ]),
        ];
    }

    protected function getPaymentMethodsSchema(): array
    {
        return [
            Grid::make(2)->schema([
                Fieldset::make('Main Card')->schema([
                    FileUpload::make('payment_section.main_card.icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('payment_section.main_card.title', 'Title'),
                    $this->getTranslatableTextarea('payment_section.main_card.description', 'Description'),
                ]),
                Fieldset::make('Top Card')->schema([
                    FileUpload::make('payment_section.top_card.icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('payment_section.top_card.title', 'Title'),
                    $this->getTranslatableTextarea('payment_section.top_card.description', 'Description'),
                ]),
                Fieldset::make('Middle Card')->schema([
                    FileUpload::make('payment_section.middle_card.icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('payment_section.middle_card.title', 'Title'),
                    $this->getTranslatableTextarea('payment_section.middle_card.description', 'Description'),
                ]),
                Fieldset::make('Bottom Card')->schema([
                    FileUpload::make('payment_section.bottom_card.icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('payment_section.bottom_card.title', 'Title'),
                    $this->getTranslatableTextarea('payment_section.bottom_card.description', 'Description'),
                ]),
            ])
        ];
    }

    protected function getFeaturesSchema(): array
    {
        return [
            Grid::make(3)->schema([
                Fieldset::make('Main Card')->schema([
                    FileUpload::make('features_section.main_card.icon')->label('Icon')->image()->disk('public')->live(onBlur: true),
                    $this->getTranslatableTextInput('features_section.main_card.title', 'Title'),
                    $this->getTranslatableTextarea('features_section.main_card.description', 'Description'),
                ]),
                Fieldset::make('Wallet Card')->schema([
                    TextInput::make('features_section.wallet_card.fund_value')->label('Fund Value')->live(onBlur: true),
                    $this->getTranslatableTextInput('features_section.wallet_card.title', 'Title'),
                    $this->getTranslatableTextarea('features_section.wallet_card.description', 'Description'),
                ]),
                Fieldset::make('Chat Card')->schema([
                    $this->getTranslatableTextInput('features_section.chat_card.title', 'Title'),
                    $this->getTranslatableTextarea('features_section.chat_card.description', 'Description'),
                    $this->getTranslatableTextInput('features_section.chat_card.user1_name', 'User 1 Name'),
                    $this->getTranslatableTextInput('features_section.chat_card.user1_message', 'User 1 Message'),
                    $this->getTranslatableTextInput('features_section.chat_card.user2_name', 'User 2 Name'),
                    $this->getTranslatableTextInput('features_section.chat_card.user2_message', 'User 2 Message'),
                ]),
            ])
        ];
    }

    protected function getFaqSchema(): array
    {
        return [
            $this->getTranslatableTextInput('faq_section.faq.title', 'Title'),
            $this->getTranslatableTextInput('faq_section.faq.subtitle', 'SubTitle'),
            Grid::make(2)->schema([
                Fieldset::make('Main Card')->schema([
                    $this->getTranslatableMedia('faq_section.main_card.file', 'Image/Video File'),
                    $this->getTranslatableTextInput('faq_section.main_card.title', 'Title'),
                    $this->getTranslatableTextarea('faq_section.main_card.description', 'Description'),
                ]),
                Repeater::make('faq_section.faqs')->schema([
                    $this->getTranslatableTextInput('question', 'Question'),
                    $this->getTranslatableTextarea('answer', 'Answer'),
                ])->collapsible()->cloneable()
                    ->itemLabel(fn(array $state): ?string => Str::words($state['question']['en'], 7) ?? null),
            ])
        ];
    }

    protected function getContactSchema(): array
    {
        return [
            $this->getTranslatableTextInput('contact_section.title', 'Section Title'),
            $this->getTranslatableTextarea('contact_section.description', 'Section Description'),
            Grid::make(2)->schema([
                TextInput::make('contact_section.phone_number')->label('Phone Number')->tel()->live(onBlur: true),
                TextInput::make('contact_section.email')->label('Email Address')->email()->live(onBlur: true),
                TextInput::make('contact_section.address')->label('Address')->live(onBlur: true),
            ]),
            Repeater::make('contact_section.socials')->schema([
                FileUpload::make('icon')->label('Platform Icon')->disk('public')->live(onBlur: true),
                TextInput::make('link')->label('Full URL')->url()->live(onBlur: true),
            ])->grid(2)->collapsible()->cloneable()
                ->itemLabel(fn(array $state): ?string => $state['link'] ?? null),
        ];
    }

    protected function getFooterSchema(): array
    {
        return [
            Repeater::make('footer_section.payments')->label('Payment logos')->schema([
                FileUpload::make("image")->label('image')->image()->disk('public')->live(onBlur: true),
            ]),
            Fieldset::make('Report an Issue Link')->schema([
                Grid::make(2)->schema([
                    Toggle::make('report_issue_settings.enabled')
                        ->label('Show in Footer')
                        ->onColor('success')
                        ->offColor('danger')
                        ->onIcon('heroicon-o-check-circle')
                        ->offIcon('heroicon-o-x-circle')
                        ->live(onBlur: true)
                        ->default(true),
                    TextInput::make('report_issue_settings.position')
                        ->label('Position/Order')
                        ->numeric()
                        ->default(999)
                        ->live(onBlur: true)
                        ->helperText('Lower numbers appear first'),
                ]),
                $this->getTranslatableTextInput('report_issue_settings.label', 'Link Label'),
            ]),
        ];
    }

    /**
     * This method is automatically called when a field with ->live() is updated.
     * @param string $name
     * @param mixed $value
     * @return void
     */
    public function updated(string $name, $value): void
    {
        $this->save();
    }
}
