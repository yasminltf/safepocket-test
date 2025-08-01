<?php

namespace App\Filament\Resources\CommissionConfigResource\Pages;

use App\Filament\Resources\CommissionConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommissionConfig extends EditRecord
{
    protected static string $resource = CommissionConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
