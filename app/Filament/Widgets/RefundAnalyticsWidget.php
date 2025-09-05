<?php

namespace App\Filament\Widgets;

use App\Models\CommissionConfig;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RefundAnalyticsWidget extends ChartWidget
{
    protected static ?string $heading = 'Refunds vs Revenue Trend';

    protected int|string|array $columnSpan = 'full';

    protected $listeners = ['period-changed' => 'updatePeriod'];

    public $period = 'month';

    public function updatePeriod($period)
    {
        $this->period = $period;
    }

    protected function getData(): array
    {
        $period = $this->period ?? request()->get('period', 'month');
        $dates = $this->getDateRange($period);

        // Get daily data for both revenue and refunds
        $dailyData = [];
        $start = Carbon::parse($dates[0]);
        $end = Carbon::parse($dates[1]);

        while ($start <= $end) {
            $dateKey = $start->format('Y-m-d');

            // Calculate revenue for this date
            $dailyRevenue = WalletTransaction::where('type', 'transaction_payment')
                ->where('status', 'completed')
                ->whereDate('created_at', $dateKey)
                ->get()
                ->sum(function ($walletTx) {
                    if ($walletTx->relatedTransaction && $walletTx->relatedTransaction->product) {
                        $amount = $walletTx->relatedTransaction->product->price;

                        return CommissionConfig::calculatePlatformFeeForDate($amount, $walletTx->created_at);
                    }

                    return 0;
                });

            // Calculate refunds for this date
            $dailyRefunds = WalletTransaction::where('type', 'transaction_refund')
                ->where('status', 'completed')
                ->whereDate('created_at', $dateKey)
                ->sum('amount');

            $dailyData[] = [
                'date' => $start->format('M j'),
                'revenue' => $dailyRevenue,
                'refunds' => abs($dailyRefunds),
            ];

            $start->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Platform Revenue',
                    'data' => array_column($dailyData, 'revenue'),
                    'borderColor' => 'rgb(34, 197, 94)',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'fill' => false,
                    'type' => 'line',
                ],
                [
                    'label' => 'Refunds',
                    'data' => array_column($dailyData, 'refunds'),
                    'borderColor' => 'rgb(239, 68, 68)',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => false,
                    'type' => 'line',
                ],
            ],
            'labels' => array_column($dailyData, 'date'),
        ];
    }

    protected function getType(): string
    {
        return 'line';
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
}
