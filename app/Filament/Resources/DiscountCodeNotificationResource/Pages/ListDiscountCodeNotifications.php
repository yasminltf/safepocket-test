<?php

namespace App\Filament\Resources\DiscountCodeNotificationResource\Pages;

use App\Filament\Resources\DiscountCodeNotificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDiscountCodeNotifications extends ListRecords
{
    protected static string $resource = DiscountCodeNotificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
