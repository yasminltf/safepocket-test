<?php

namespace App\Filament\Resources\VerificationConfigResource\Pages;

use App\Filament\Resources\VerificationConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVerificationConfigs extends ListRecords
{
    protected static string $resource = VerificationConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
