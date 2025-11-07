<?php

namespace App\Filament\Resources\KycSentenceResource\Pages;

use App\Filament\Resources\KycSentenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKycSentences extends ListRecords
{
    protected static string $resource = KycSentenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
