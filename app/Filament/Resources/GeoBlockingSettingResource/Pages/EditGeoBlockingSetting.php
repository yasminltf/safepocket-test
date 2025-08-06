<?php

namespace App\Filament\Resources\GeoBlockingSettingResource\Pages;

use App\Filament\Resources\GeoBlockingSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditGeoBlockingSetting extends EditRecord
{
    protected static string $resource = GeoBlockingSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reset')
                ->label('Reset Settings')
                ->icon('heroicon-o-arrow-path')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reset Geo Blocking Settings')
                ->modalDescription('This will reset all geo blocking settings to default values. This action cannot be undone.')
                ->modalSubmitActionLabel('Yes, reset settings')
                ->action(function () {
                    $this->record->update([
                        'geo_blocking_enabled' => false,
                        'allowed_countries' => [],
                        'allowed_ips' => [],
                        'blocked_message' => 'Access to this application is not available in your region.',
                    ]);
                }),
        ];
    }




}
