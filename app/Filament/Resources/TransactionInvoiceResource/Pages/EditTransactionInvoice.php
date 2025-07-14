<?php

namespace App\Filament\Resources\TransactionInvoiceResource\Pages;

use App\Filament\Resources\TransactionInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransactionInvoice extends EditRecord
{
    protected static string $resource = TransactionInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
} 