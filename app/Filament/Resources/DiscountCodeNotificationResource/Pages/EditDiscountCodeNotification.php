<?php

namespace App\Filament\Resources\DiscountCodeNotificationResource\Pages;

use App\Filament\Resources\DiscountCodeNotificationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDiscountCodeNotification extends EditRecord
{
    protected static string $resource = DiscountCodeNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
