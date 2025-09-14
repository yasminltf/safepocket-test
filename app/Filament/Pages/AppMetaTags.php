<?php

namespace App\Filament\Pages;

use App\Models\HeadTag;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class AppMetaTags extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.app-meta-tags';

    public array $data = [];

    public function form(Form $form): Form
    {
        return $form->schema(
            [
                Textarea::make('content')
                    ->label('Head Content (Meta Tags)')
                    ->helperText('Paste any meta tags. what you put here will be directly pasted in the head tag of document.')
                    ->required()
                    ->live(onBlur: true)
            ]
        )->statePath('data');
    }

    private function getTags(): HeadTag
    {
        return HeadTag::firstOrCreate();
    }

    public function mount(): void
    {
        $this->form->fill($this->getTags()->attributesToArray());
    }

    public function save(): void
    {
        if (!isset($this->data['content']))
            return;

        $this->getTags()->update(['content' => $this->data['content']]);

        Notification::make()->title('Settings Saved')->success()->send();
    }
}
