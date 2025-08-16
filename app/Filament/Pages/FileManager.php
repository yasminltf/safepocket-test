<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Navigation\NavigationItem;
use Filament\Navigation\NavigationGroup;

class FileManager extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-folder-open';
    
    protected static ?string $navigationGroup = 'System';
    
    protected static ?string $navigationLabel = 'File Manager';
    
    protected static ?int $navigationSort = 100;
    
    protected static string $view = 'admin.file-manager.index';
    
    protected static ?string $title = 'S3 File Manager';
    
    protected static ?string $slug = 'file-manager';
    
    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make(static::getNavigationLabel())
                ->icon(static::getNavigationIcon())
                ->group(static::getNavigationGroup())
                ->sort(static::getNavigationSort())
                ->url('/admin/file-manager')
                ->isActiveWhen(fn (): bool => request()->routeIs('admin.file-manager.index')),
        ];
    }
    
    public static function getNavigationGroup(): ?string
    {
        return 'System';
    }
    
    public static function getNavigationSort(): ?int
    {
        return 100;
    }
}
