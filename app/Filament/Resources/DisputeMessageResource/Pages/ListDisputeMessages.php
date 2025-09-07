<?php

namespace App\Filament\Resources\DisputeMessageResource\Pages;

use App\Filament\Resources\DisputeMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDisputeMessages extends ListRecords
{
    protected static string $resource = DisputeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
