<?php

namespace App\Filament\Resources\WalletInvoiceResource\Pages;

use App\Filament\Resources\WalletInvoiceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWalletInvoice extends EditRecord
{
    protected static string $resource = WalletInvoiceResource::class;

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