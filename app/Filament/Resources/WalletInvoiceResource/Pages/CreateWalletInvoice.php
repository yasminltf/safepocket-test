<?php

namespace App\Filament\Resources\WalletInvoiceResource\Pages;

use App\Filament\Resources\WalletInvoiceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWalletInvoice extends CreateRecord
{
    protected static string $resource = WalletInvoiceResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
} 