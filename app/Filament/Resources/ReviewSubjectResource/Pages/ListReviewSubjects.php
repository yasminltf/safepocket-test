<?php

namespace App\Filament\Resources\ReviewSubjectResource\Pages;

use App\Filament\Resources\ReviewSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReviewSubjects extends ListRecords
{
    protected static string $resource = ReviewSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
