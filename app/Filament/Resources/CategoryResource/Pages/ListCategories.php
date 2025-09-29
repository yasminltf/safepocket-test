<?php

namespace App\Filament\Resources\CategoryResource\Pages;

use App\Filament\Resources\CategoryResource;
use App\Models\Category;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListCategories extends ListRecords
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [
            Actions\CreateAction::make(),
        ];
        
        // Add back button when viewing subcategories
        if (request()->has('parent_id')) {
            $actions[] = Actions\Action::make('back_to_categories')
                ->label('Back to Categories')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(static::getResource()::getUrl('index'));
        }
        
        return $actions;
    }

    protected function getTableQuery(): Builder
    {
        $query = parent::getTableQuery();
        
        // If parent_id is provided, show only subcategories of that parent
        if (request()->has('parent_id')) {
            $parentId = request()->get('parent_id');
            $query->where('parent_id', $parentId);
        } else {
            // Show only main categories by default
            $query->whereNull('parent_id');
        }
        
        return $query;
    }

    public function getTitle(): string
    {
        if (request()->has('parent_id')) {
            $parentId = request()->get('parent_id');
            $parent = Category::find($parentId);
            return $parent ? "Subcategories of {$parent->name}" : 'Subcategories';
        }
        
        return 'Categories';
    }
}
