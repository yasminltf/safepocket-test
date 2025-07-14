<?php

namespace App\Filament\Resources\WalletInvoiceResource\Pages;

use App\Filament\Resources\WalletInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewWalletInvoice extends ViewRecord
{
    protected static string $resource = WalletInvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
} 