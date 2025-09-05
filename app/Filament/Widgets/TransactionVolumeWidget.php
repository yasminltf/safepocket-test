<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class TransactionVolumeWidget extends ChartWidget
{
    protected static ?string $heading = 'Transaction Volume by Status';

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

        // Get transaction counts by status
        $statusCounts = Transaction::whereBetween('created_at', $dates)
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statusLabels = [
            1 => 'Pending',
            2 => 'Confirmed',
            3 => 'Paid',
            4 => 'Shipped',
            5 => 'Delivered',
            6 => 'Completed',
            7 => 'Cancelled',
            8 => 'Disputed',
            9 => 'Refunded',
        ];

        $labels = [];
        $data = [];
        $backgroundColors = [
            'rgba(255, 206, 86, 0.6)',   // Pending - Yellow
            'rgba(54, 162, 235, 0.6)',   // Confirmed - Blue
            'rgba(75, 192, 192, 0.6)',   // Paid - Teal
            'rgba(153, 102, 255, 0.6)',  // Shipped - Purple
            'rgba(255, 159, 64, 0.6)',   // Delivered - Orange
            'rgba(75, 192, 75, 0.6)',    // Completed - Green
            'rgba(255, 99, 132, 0.6)',   // Cancelled - Red
            'rgba(199, 199, 199, 0.6)',  // Disputed - Gray
            'rgba(255, 99, 99, 0.6)',    // Refunded - Light Red
        ];

        foreach ($statusCounts as $status => $count) {
            if (isset($statusLabels[$status])) {
                $labels[] = $statusLabels[$status];
                $data[] = $count;
            }
        }

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => array_slice($backgroundColors, 0, count($data)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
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
