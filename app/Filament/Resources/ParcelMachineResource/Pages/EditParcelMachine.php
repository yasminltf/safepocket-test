<?php

namespace App\Filament\Resources\ParcelMachineResource\Pages;

use App\Filament\Resources\ParcelMachineResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParcelMachine extends EditRecord
{
    protected static string $resource = ParcelMachineResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
