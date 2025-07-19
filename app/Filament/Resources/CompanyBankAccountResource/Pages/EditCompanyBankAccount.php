<?php

namespace App\Filament\Resources\CompanyBankAccountResource\Pages;

use App\Filament\Resources\CompanyBankAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyBankAccount extends EditRecord
{
    protected static string $resource = CompanyBankAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
