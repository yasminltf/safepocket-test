<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        $search = $this->getTableSearch();

        // Check if search query is numeric and greater than 5000
        if (is_numeric($search) && $search > 5000) {
            $actualId = $search - 5000;
            return $query->where('id', $actualId);
        }

        // Apply default search behavior for other cases
        return parent::applySearchToTableQuery($query);
    }
}
