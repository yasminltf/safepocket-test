<?php

namespace App\Filament\Resources\GeoBlockingSettingResource\Pages;

use App\Filament\Resources\GeoBlockingSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Models\GeoBlockingSetting;

class ListGeoBlockingSettings extends ListRecords
{
    protected static string $resource = GeoBlockingSettingResource::class;

    protected function afterTableQuery(): void
    {
        // If there's a record, redirect to edit page
        $record = GeoBlockingSetting::first();
        if ($record) {
            $this->redirect($this->getResource()::getUrl('edit', ['record' => $record]));
        }
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'heroicon-o-globe-alt';
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No geo blocking settings found';
    }

    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Geo blocking settings will be created automatically. Please refresh the page.';
    }

    protected function getTableEmptyStateActions(): array
    {
        return [
            Actions\Action::make('refresh')
                ->label('Refresh Page')
                ->icon('heroicon-o-arrow-path')
                ->action(fn () => $this->redirect(request()->url())),
        ];
    }
}
