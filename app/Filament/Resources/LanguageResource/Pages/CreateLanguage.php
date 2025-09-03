<?php

namespace App\Filament\Resources\LanguageResource\Pages;

use App\Filament\Resources\LanguageResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use function Pest\Laravel\artisan;

class CreateLanguage extends CreateRecord
{
    protected static string $resource = LanguageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['name'] = Str::ucfirst($data['name']);
        $data['key'] = Str::lower($data['key']);

        $newTranslations = $data['newlang_translations'];
        $translationKey = $data['key'];

        Log::info('new translation file generation begining for '.$translationKey);

        $filePath = resource_path('js/lang').'/'.$translationKey.'.js';
        Log::info('the new file path : '. $filePath);

        $created = File::put($filePath, $newTranslations);
        if ($created)
            Log::info('file created for new locale '.$translationKey.' result : '.$created);
        else
            Log::error('file creation for new locale '.$translationKey.' failed : '.$created);

        $permissionSet = chmod($filePath, 644);
        if ($permissionSet)
            Log::info('permission setting for new locale '.$translationKey);
        else
            Log::error('permission setting for new locale '.$translationKey);

        Log::info('started importing translations for new locale '.$translationKey);
        $ranCommand = Artisan::call('translations:import', ['--locale' => $translationKey]);
        Log::info('finished importing translations for new locale '.$translationKey, ['result' => $ranCommand]);

        unset($data['en_translations']);
        unset($data['newlang_translations']);

        return $data;
    }
}
