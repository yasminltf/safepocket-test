<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTransaction extends ViewRecord
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('download_receipt')
                ->label('Download Receipt')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn ($record) => $record->shipping?->receipt_path 
                    ? '/admin/files/' . urlencode($record->shipping->receipt_path) . '?download=1'
                    : null)
                ->openUrlInNewTab()
                ->visible(fn ($record) => $record->shipping?->receipt_path),
            Actions\Action::make('download_delivery_image')
                ->label('Download Delivery Image')
                ->icon('heroicon-o-photo')
                ->url(fn ($record) => $record->shipping?->delivery_image_path 
                    ? '/admin/files/' . urlencode($record->shipping->delivery_image_path) . '?download=1'
                    : null)
                ->openUrlInNewTab()
                ->visible(fn ($record) => $record->shipping?->delivery_image_path),
        ];
    }
}

