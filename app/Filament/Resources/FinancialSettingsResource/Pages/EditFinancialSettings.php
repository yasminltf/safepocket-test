<?php

namespace App\Filament\Resources\FinancialSettingsResource\Pages;

use App\Filament\Resources\FinancialSettingsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFinancialSettings extends EditRecord
{
    protected static string $resource = FinancialSettingsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
