<?php

namespace App\Filament\Resources\DiscountCodeUsageResource\Pages;

use App\Filament\Resources\DiscountCodeUsageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDiscountCodeUsages extends ListRecords
{
    protected static string $resource = DiscountCodeUsageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
