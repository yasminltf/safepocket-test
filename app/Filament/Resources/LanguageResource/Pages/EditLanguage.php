<?php

namespace App\Filament\Resources\LanguageResource\Pages;

use App\Filament\Resources\LanguageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EditLanguage extends EditRecord
{
    protected static string $resource = LanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['original_newlang_translations'] !== $data['newlang_translations'])
        {
            $data['name'] = Str::ucfirst($data['name']);
            $data['key'] = Str::lower($data['key']);

            $newTranslations = $data['newlang_translations'];
            $translationKey = $data['key'];

            Log::info('new translation file generation begining for ' . $translationKey);

            $filePath = resource_path('js/lang') . '/' . $translationKey . '.js';
            Log::info('the new file path : ' . $filePath);

            $created = File::put($filePath, $newTranslations);
            if ($created)
                Log::info('file created for new locale ' . $translationKey . ' result : ' . $created);
            else
                Log::error('file creation for new locale ' . $translationKey . ' failed : ' . $created);

            $permissionSet = chmod($filePath, 644);
            if ($permissionSet)
                Log::info('permission setting for new locale ' . $translationKey);
            else
                Log::error('permission setting for new locale ' . $translationKey);

            Log::info('started importing translations for new locale ' . $translationKey);
            $ranCommand = Artisan::call('translations:import', ['--locale' => $translationKey, '--clear' => true]);
            Log::info('finished importing translations for new locale ' . $translationKey, ['result' => $ranCommand]);
        }

        unset($data['en_translations']);
        unset($data['newlang_translations']);
        unset($data['original_newlang_translations']);

        return $data;
    }
}
