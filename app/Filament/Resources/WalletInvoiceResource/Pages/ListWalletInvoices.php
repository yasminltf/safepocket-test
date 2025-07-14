<?php

namespace App\Filament\Resources\WalletInvoiceResource\Pages;

use App\Filament\Resources\WalletInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWalletInvoices extends ListRecords
{
    protected static string $resource = WalletInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action since invoices are created automatically
        ];
    }
} 