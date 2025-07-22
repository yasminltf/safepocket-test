<?php

namespace App\Filament\Resources\VerificationConfigResource\Pages;

use App\Filament\Resources\VerificationConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditVerificationConfig extends EditRecord
{
    protected static string $resource = VerificationConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
