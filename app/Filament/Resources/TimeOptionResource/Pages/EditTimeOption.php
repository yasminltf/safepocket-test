<?php

namespace App\Filament\Resources\TimeOptionResource\Pages;

use App\Filament\Resources\TimeOptionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTimeOption extends EditRecord
{
    protected static string $resource = TimeOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
