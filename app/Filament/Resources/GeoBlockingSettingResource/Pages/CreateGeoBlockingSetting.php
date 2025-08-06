<?php

namespace App\Filament\Resources\GeoBlockingSettingResource\Pages;

use App\Filament\Resources\GeoBlockingSettingResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\GeoBlockingSetting;

class CreateGeoBlockingSetting extends CreateRecord
{
    protected static string $resource = GeoBlockingSettingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->record]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Delete any existing settings to ensure only one record
        GeoBlockingSetting::query()->delete();
        
        return $data;
    }

    protected function afterCreate(): void
    {
        // Ensure only one record exists
        $records = GeoBlockingSetting::orderBy('id', 'desc')->skip(1)->get();
        if ($records->count() > 0) {
            $records->each->delete();
        }
    }
}
