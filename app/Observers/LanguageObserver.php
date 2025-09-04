<?php

namespace App\Observers;

use App\Models\Language;
use App\Models\Translation;
use Illuminate\Support\Facades\Log;

class LanguageObserver
{
    /**
     * Handle the Language "created" event.
     */
    public function created(Language $language): void
    {
        // Skip if this is the English language (base language)
        if ($language->code === 'en') {
            return;
        }

        // Clone all English translations for the new language
        $this->cloneEnglishTranslations($language->code);
    }

    /**
     * Clone all English translations for a new language
     */
    private function cloneEnglishTranslations(string $newLocale): void
    {
        try {
            $englishTranslations = Translation::where('locale', 'en')
                ->where('is_active', true)
                ->get();

            if ($englishTranslations->isEmpty()) {
                Log::warning("No English translations found to clone for language: {$newLocale}");
                return;
            }

            $clonedCount = 0;
            foreach ($englishTranslations as $translation) {
                // Check if translation already exists for this locale
                $exists = Translation::where('locale', $newLocale)
                    ->where('key', $translation->key)
                    ->exists();

                if (!$exists) {
                    Translation::create([
                        'locale' => $newLocale,
                        'key' => $translation->key,
                        'value' => $translation->value, // Clone the English value as default
                        'is_active' => true,
                    ]);
                    $clonedCount++;
                }
            }

            Log::info("Cloned {$clonedCount} English translations for language: {$newLocale}");
        } catch (\Exception $e) {
            Log::error("Failed to clone English translations for language: {$newLocale}", [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle the Language "updated" event.
     */
    public function updated(Language $language): void
    {
        //
    }

    /**
     * Handle the Language "deleted" event.
     */
    public function deleted(Language $language): void
    {
        //
    }

    /**
     * Handle the Language "restored" event.
     */
    public function restored(Language $language): void
    {
        //
    }

    /**
     * Handle the Language "force deleted" event.
     */
    public function forceDeleted(Language $language): void
    {
        //
    }
}
