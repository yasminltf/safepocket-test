<?php

namespace App\Filament\Resources\DisputeMessageResource\Pages;

use App\Filament\Resources\DisputeMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDisputeMessage extends EditRecord
{
    protected static string $resource = DisputeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
