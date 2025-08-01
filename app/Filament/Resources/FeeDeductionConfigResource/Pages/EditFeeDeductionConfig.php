<?php

namespace App\Filament\Resources\FeeDeductionConfigResource\Pages;

use App\Filament\Resources\FeeDeductionConfigResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFeeDeductionConfig extends EditRecord
{
    protected static string $resource = FeeDeductionConfigResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
