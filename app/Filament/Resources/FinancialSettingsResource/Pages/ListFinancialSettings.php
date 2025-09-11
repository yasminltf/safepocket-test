<?php

namespace App\Filament\Resources\FinancialSettingsResource\Pages;

use App\Filament\Resources\FinancialSettingsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFinancialSettings extends ListRecords
{
    protected static string $resource = FinancialSettingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
