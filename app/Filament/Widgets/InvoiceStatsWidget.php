<?php

namespace App\Filament\Widgets;

use App\Models\TransactionInvoice;
use App\Models\WalletInvoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class InvoiceStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $transactionInvoices = TransactionInvoice::query();
        $walletInvoices = WalletInvoice::query();

        return [
            Stat::make('Pending Transaction Invoices', $transactionInvoices->where('status', 'pending')->count())
                ->description('Awaiting payment confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.transaction-invoices.index', ['tableFilters[status][value]' => 'pending'])),

            Stat::make('Pending Wallet Invoices', $walletInvoices->where('status', 'pending')->count())
                ->description('Awaiting payment confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.wallet-invoices.index', ['tableFilters[status][value]' => 'pending'])),

            Stat::make('Total Paid Today', 
                '€' . number_format(
                    $transactionInvoices->where('status', 'paid')
                        ->whereDate('paid_at', today())
                        ->sum('amount') +
                    $walletInvoices->where('status', 'paid')
                        ->whereDate('paid_at', today())
                        ->sum('amount'), 
                    2
                )
            )
                ->description('Total payments received today')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('success'),

            Stat::make('Expired Invoices', 
                $transactionInvoices->where('status', 'expired')->count() +
                $walletInvoices->where('status', 'expired')->count()
            )
                ->description('Invoices that have expired')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
} 