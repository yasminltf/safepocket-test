<?php

namespace App\Filament\Resources\UserVerificationResource\Pages;

use App\Filament\Resources\UserVerificationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserVerifications extends ListRecords
{
    protected static string $resource = UserVerificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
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
} 