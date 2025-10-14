<?php

namespace App\Console\Commands;

use App\Models\Translation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class ImportTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translations:import {--locale= : Import specific locale only} {--clear : Clear existing translations before import} {--force : Force overwrite manually modified translations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import translations from JS files to database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $langPath = resource_path('js/lang');

        if (!File::isDirectory($langPath)) {
            $this->error('Language directory not found: ' . $langPath);
            return 1;
        }

        $files = File::files($langPath);
        $importedCount = 0;

        foreach ($files as $file) {
            if (strtolower($file->getExtension()) !== 'js') {
                continue;
            }

            $locale = $file->getFilenameWithoutExtension();

            // Skip if specific locale is requested and doesn't match
            if ($this->option('locale') && $locale !== $this->option('locale')) {
                continue;
            }

            $this->info("Importing translations for locale: {$locale}");

            // Clear existing translations if requested
            if ($this->option('clear')) {
                Translation::where('locale', $locale)->delete();
                $this->info("Cleared existing translations for {$locale}");
            }

            try {
                $content = $file->getContents();
                $translations = $this->parseJsFile($content);

                $count = $this->importTranslations($locale, $translations);
                $importedCount += $count;

                $this->info("Imported {$count} translations for {$locale}");

                Cache::forget("api_translations_{$locale}");

            } catch (\Exception $e) {
                $this->error("Error importing {$locale}: " . $e->getMessage());
            }
        }

        Translation::clearAllCache();

        $this->info("Total translations imported: {$importedCount}");
        return 0;
    }

    /**
     * Parse JS file content and extract translations
     */
    private function parseJsFile(string $content): array
    {
        // Remove export default and semicolon
        $content = preg_replace('/^\s*export\s+default\s+/', '', $content);
        $content = rtrim(trim($content), ';');

        // Remove comments
        $content = preg_replace('/\/\*[\s\S]*?\*\/|\/\/.*/', '', $content);

        // Fix trailing commas
        $content = preg_replace('/,\s*([}\]])/', '$1', $content);

        // Convert to valid JSON
        $jsonString = $this->convertJsObjectToJson($content);

        $translations = json_decode($jsonString, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \Exception('Failed to parse JS file: ' . json_last_error_msg());
        }

        return $translations;
    }

    /**
     * Convert JS object to JSON string
     */
    private function convertJsObjectToJson(string $jsContent): string
    {
        $length = strlen($jsContent);
        $jsonOutput = '';
        $inString = false;
        $stringDelimiter = '';
        $isKey = true;

        for ($i = 0; $i < $length; $i++) {
            $char = $jsContent[$i];
            $prevChar = ($i > 0) ? $jsContent[$i - 1] : '';

            if ($inString) {
                if ($char === '\\') {
                    $nextChar = $jsContent[$i + 1] ?? '';
                    if ($nextChar === "'") {
                        $jsonOutput .= "'";
                        $i++;
                    } else {
                        $jsonOutput .= $char . $nextChar;
                        $i++;
                    }
                } elseif ($char === $stringDelimiter) {
                    $inString = false;
                    $jsonOutput .= '"';
                } elseif ($char === '"') {
                    $jsonOutput .= '\\"';
                } else {
                    $jsonOutput .= $char;
                }
            } else {
                switch ($char) {
                    case "'":
                    case '"':
                        $inString = true;
                        $stringDelimiter = $char;
                        $jsonOutput .= '"';
                        break;
                    case ':':
                        $jsonOutput .= $char;
                        $isKey = false;
                        break;
                    case '{':
                        $jsonOutput .= $char;
                        $isKey = true;
                        break;
                    case ',':
                        $jsonOutput .= $char;
                        $isKey = true;
                        break;
                    case '}':
                    case ']':
                    case ' ':
                    case "\n":
                    case "\r":
                    case "\t":
                        $jsonOutput .= $char;
                        break;
                    default:
                        if ($isKey && preg_match('/[a-zA-Z0-9_]/', $char)) {
                            $key = '';
                            while ($i < $length && preg_match('/[a-zA-Z0-9_]/', $jsContent[$i])) {
                                $key .= $jsContent[$i];
                                $i++;
                            }
                            $i--;
                            $jsonOutput .= '"' . $key . '"';
                        } else {
                            $jsonOutput .= $char;
                        }
                        break;
                }
            }
        }

        return $jsonOutput;
    }

    /**
     * Import translations to database
     */
    private function importTranslations(string $locale, array $translations, string $prefix = ''): int
    {
        $count = 0;

        foreach ($translations as $key => $value) {
            $fullKey = $prefix ? $prefix . '.' . $key : $key;

            if (is_array($value)) {
                $count += $this->importTranslations($locale, $value, $fullKey);
            } else {
                // Check if translation already exists and is manually modified
                $existingTranslation = Translation::where('locale', $locale)
                    ->where('key', $fullKey)
                    ->first();

                // Skip if translation exists and is manually modified (unless force is used)
                if ($existingTranslation && $existingTranslation->is_manual && !$this->option('force')) {
                    $this->line("Skipping manually modified translation: {$fullKey}");
                    continue;
                }

                Translation::updateOrCreate(
                    ['locale' => $locale, 'key' => $fullKey],
                    [
                        'value' => $value,
                        'is_active' => true,
                        'is_manual' => false // Mark as imported from file, not manual
                    ]
                );
                $count++;
            }
        }

        return $count;
    }


}
