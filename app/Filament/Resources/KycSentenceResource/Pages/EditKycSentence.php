<?php

namespace App\Filament\Resources\KycSentenceResource\Pages;

use App\Filament\Resources\KycSentenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKycSentence extends EditRecord
{
    protected static string $resource = KycSentenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
