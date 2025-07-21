<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;

class UserMediaGallery extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static string $view = 'filament.pages.user-media-gallery';
    protected static ?string $navigationLabel = 'User Media Gallery';
    protected static ?string $title = 'User Media Gallery';

    public $users;

    public function mount(): void
    {
        $this->users = User::with('verification')
        ->whereHas('verification')
        ->get();
    }
}
