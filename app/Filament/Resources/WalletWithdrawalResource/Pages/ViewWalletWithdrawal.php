<?php

namespace App\Filament\Resources\WalletWithdrawalResource\Pages;

use App\Filament\Resources\WalletWithdrawalResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewWalletWithdrawal extends ViewRecord
{
    protected static string $resource = WalletWithdrawalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions can be added here if needed
        ];
    }
} 