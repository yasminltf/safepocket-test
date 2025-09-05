<?php

namespace App\Filament\Resources\AccountingResource\Pages;

use App\Filament\Resources\AccountingResource;
use App\Filament\Widgets\AccountingStatsWidget;
use App\Filament\Widgets\RefundAnalyticsWidget;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\TransactionVolumeWidget;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;

class ListAccountings extends ListRecords
{
    protected static string $resource = AccountingResource::class;

    public $selectedPeriod = 'month';

    public function mount(): void
    {
        parent::mount();
        $this->selectedPeriod = request()->get('period', 'month');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('period_filter')
                ->label('Time Period: '.ucfirst($this->selectedPeriod))
                ->icon('heroicon-o-calendar')
                ->form([
                    Select::make('period')
                        ->label('Select Period')
                        ->options([
                            'week' => 'This Week',
                            'month' => 'This Month',
                            'quarter' => 'This Quarter',
                            'year' => 'This Year',
                        ])
                        ->default($this->selectedPeriod)
                        ->live(),
                ])
                ->action(function (array $data) {
                    $this->selectedPeriod = $data['period'];
                    $this->dispatch('period-changed', $data['period']);
                })
                ->modalHeading('Select Time Period')
                ->modalWidth('md'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            AccountingStatsWidget::class,
            RevenueChartWidget::class,
            TransactionVolumeWidget::class,
            RefundAnalyticsWidget::class,
        ];
    }

    public function getTitle(): string
    {
        return 'Accounting Dashboard';
    }
}
