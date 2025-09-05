<?php

namespace App\Filament\Widgets;

use App\Models\CommissionConfig;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class RevenueChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Daily Revenue Trend';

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

        // Get daily revenue data
        $dailyRevenue = WalletTransaction::where('type', 'transaction_payment')
            ->where('status', 'completed')
            ->whereBetween('created_at', $dates)
            ->selectRaw('DATE(created_at) as date')
            ->get()
            ->groupBy('date')
            ->map(function ($transactions, $date) {
                return $transactions->sum(function ($walletTx) {
                    if ($walletTx->relatedTransaction && $walletTx->relatedTransaction->product) {
                        $amount = $walletTx->relatedTransaction->product->price;

                        return CommissionConfig::calculatePlatformFeeForDate($amount, $walletTx->created_at);
                    }

                    return 0;
                });
            });

        $labels = [];
        $values = [];

        $start = Carbon::parse($dates[0]);
        $end = Carbon::parse($dates[1]);

        while ($start <= $end) {
            $dateKey = $start->format('Y-m-d');
            $labels[] = $start->format('M j');
            $values[] = $dailyRevenue->get($dateKey, 0);
            $start->addDay();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Platform Revenue',
                    'data' => $values,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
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
