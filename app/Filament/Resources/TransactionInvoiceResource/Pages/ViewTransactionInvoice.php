<?php

namespace App\Filament\Resources\TransactionInvoiceResource\Pages;

use App\Filament\Resources\TransactionInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTransactionInvoice extends ViewRecord
{
    protected static string $resource = TransactionInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
} 