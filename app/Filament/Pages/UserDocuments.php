<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Navigation\NavigationItem;

class UserDocuments extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    
    protected static ?string $navigationGroup = 'User Management';
    
    protected static ?string $navigationLabel = 'User Documents';
    
    protected static ?int $navigationSort = 50;
    
    protected static string $view = 'admin.user-documents.index';
    
    protected static ?string $title = 'User KYC Documents';
    
    protected static ?string $slug = 'user-documents';
    
    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make(static::getNavigationLabel())
                ->icon(static::getNavigationIcon())
                ->group(static::getNavigationGroup())
                ->sort(static::getNavigationSort())
                ->url('/admin/user-documents')
                ->isActiveWhen(fn (): bool => request()->routeIs('admin.user-documents.index')),
        ];
    }
    
    public static function getNavigationGroup(): ?string
    {
        return 'User Management';
    }
    
    public static function getNavigationSort(): ?int
    {
        return 50;
    }
}
