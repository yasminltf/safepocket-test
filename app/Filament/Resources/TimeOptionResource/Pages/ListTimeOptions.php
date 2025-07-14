<?php

namespace App\Filament\Resources\TimeOptionResource\Pages;

use App\Filament\Resources\TimeOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTimeOptions extends ListRecords
{
    protected static string $resource = TimeOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
