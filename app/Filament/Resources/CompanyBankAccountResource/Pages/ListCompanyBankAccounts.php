<?php

namespace App\Filament\Resources\CompanyBankAccountResource\Pages;

use App\Filament\Resources\CompanyBankAccountResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompanyBankAccounts extends ListRecords
{
    protected static string $resource = CompanyBankAccountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
