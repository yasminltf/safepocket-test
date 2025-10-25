<?php

namespace App\Filament\Resources\UserVerificationResource\Pages;

use App\Filament\Resources\UserVerificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListUserVerifications extends ListRecords
{
    protected static string $resource = UserVerificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_all_files')
                ->label('Download All Files (ZIP)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->url(route('admin.verification-files.download-all'))
                ->openUrlInNewTab()
                ->requiresConfirmation()
                ->modalHeading('Download All Verification Files')
                ->modalDescription('This will create a ZIP file containing all user verification files organized by user ID. The process may take a few moments depending on the number of files.')
                ->modalSubmitActionLabel('Download ZIP File'),
        ];
    }

    protected function applySearchToTableQuery(Builder $query): Builder
    {
        $search = $this->getTableSearch();

        // Check if search query is numeric and greater than 5000
        if (is_numeric($search) && $search > 5000) {
            $actualId = $search - 5000;
            return $query->where('user_id', $actualId);
        }

        // Apply default search behavior for other cases
        return parent::applySearchToTableQuery($query);
    }
} 