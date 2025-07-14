<?php

namespace App\Filament\Resources\TransactionInvoiceResource\Pages;

use App\Filament\Resources\TransactionInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactionInvoices extends ListRecords
{
    protected static string $resource = TransactionInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action since invoices are created automatically
        ];
    }
} 