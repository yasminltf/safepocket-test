<?php

namespace App\Filament\Resources\TransactionInvoiceResource\Pages;

use App\Filament\Resources\TransactionInvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTransactionInvoice extends CreateRecord
{
    protected static string $resource = TransactionInvoiceResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
} 