<?php

namespace App\Filament\Widgets;

use App\Models\CommissionConfig;
use App\Models\DiscountCodeUsage;
use App\Models\Transaction;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AccountingStatsWidget extends StatsOverviewWidget
{
    protected $listeners = ['period-changed' => 'updatePeriod'];

    public $period = 'month';

    public function updatePeriod($period)
    {
        $this->period = $period;
    }

    protected function getStats(): array
    {
        $period = $this->period ?? request()->get('period', 'month');
        $dates = $this->getDateRange($period);

        // Calculate total transaction volume
        $totalVolume = Transaction::with('product')
            ->whereBetween('created_at', $dates)
            ->get()
            ->sum(function ($transaction) {
                return $transaction->product ? $transaction->product->price : 0;
            });

        // Calculate platform fees (our revenue)
        $platformRevenue = WalletTransaction::where('type', 'transaction_payment')
            ->where('status', 'completed')
            ->whereBetween('created_at', $dates)
            ->get()
            ->sum(function ($walletTx) {
                if ($walletTx->relatedTransaction && $walletTx->relatedTransaction->product) {
                    $amount = $walletTx->relatedTransaction->product->price;

                    return CommissionConfig::calculatePlatformFeeForDate($amount, $walletTx->created_at);
                }

                return 0;
            });

        // Calculate total refunds
        $totalRefunds = WalletTransaction::where('type', 'transaction_refund')
            ->where('status', 'completed')
            ->whereBetween('created_at', $dates)
            ->sum('amount');

        // Calculate discount costs
        $discountCosts = DiscountCodeUsage::whereBetween('used_at', $dates)
            ->sum('discount_amount');

        // Net revenue (platform fees minus refunds and discount costs)
        $netRevenue = $platformRevenue - abs($totalRefunds) - $discountCosts;

        // Transaction count
        $transactionCount = Transaction::whereBetween('created_at', $dates)->count();

        return [
            Stat::make('Total Transaction Volume', '€'.number_format($totalVolume, 2))
                ->description($this->getPeriodDescription($period))
                ->icon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Platform Revenue', '€'.number_format($platformRevenue, 2))
                ->description('Commission fees earned')
                ->icon('heroicon-o-chart-bar-square')
                ->color('primary'),

            Stat::make('Net Revenue', '€'.number_format($netRevenue, 2))
                ->description('After refunds and discounts')
                ->icon('heroicon-o-calculator')
                ->color($netRevenue >= 0 ? 'success' : 'danger'),

            Stat::make('Total Transactions', number_format($transactionCount))
                ->description($this->getPeriodDescription($period))
                ->icon('heroicon-o-credit-card')
                ->color('info'),

            Stat::make('Total Refunds', '€'.number_format(abs($totalRefunds), 2))
                ->description('Refunded to customers')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('warning'),

            Stat::make('Discount Costs', '€'.number_format($discountCosts, 2))
                ->description('Discount codes used')
                ->icon('heroicon-o-ticket')
                ->color('gray'),
        ];
    }

    protected function getDateRange(string $period): array
    {
        $now = Carbon::now();

        switch ($period) {
            case 'week':
                return [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()];
            case 'month':
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
            case 'quarter':
                return [$now->copy()->startOfQuarter(), $now->copy()->endOfQuarter()];
            case 'year':
                return [$now->copy()->startOfYear(), $now->copy()->endOfYear()];
            default:
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
        }
    }

    protected function getPeriodDescription(string $period): string
    {
        switch ($period) {
            case 'week':
                return 'This week';
            case 'month':
                return 'This month';
            case 'quarter':
                return 'This quarter';
            case 'year':
                return 'This year';
            default:
                return 'This month';
        }
    }
}
