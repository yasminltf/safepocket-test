<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class TranslationManager extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-language';
    protected static ?string $navigationGroup = 'Settings';
    protected static string $view = 'filament.pages.translation-manager';
    protected static ?string $title = 'Translation Manager';

    public function getTitle(): string | Htmlable
    {
        return 'Manage Translations';
    }
}
