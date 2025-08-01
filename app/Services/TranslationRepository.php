<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TranslationRepository
{
    /**
     * Memoization cache for translations to avoid reading files multiple times.
     * The structure is: ['en' => ['key.one' => 'value', ...], 'et' => [...]]
     *
     * @var array|null
     */
    private ?array $translations = null;

    /**
     * Get all translations for a given locale, with an optional search query.
     * This method prepares the data for the Livewire component's table view.
     *
     * @param string $locale The language code (e.g., 'en').
     * @param string|null $search The search term.
     * @return Collection A collection of structured arrays: [['id' => 'key', 'key' => 'key', 'value' => 'value'], ...].
     */
    public function get(string $locale, ?string $search = null): Collection
    {
        $this->loadTranslations(); // Ensure translations are loaded

        if (!isset($this->translations[$locale]))
            return collect();

        // Get the flattened array for the selected locale
        $flattened = $this->translations[$locale];

        // Transform the flat key-value array into a structured collection for the view
        $structuredCollection = collect($flattened)
            ->map(function ($value, $key) {
            return ['id' => $key, 'key' => $key, 'value' => $value];
        })->values(); // Use values() to reset keys to 0, 1, 2...

        // If no search term, return the full collection
        if (empty($search))
            return $structuredCollection;

        // Apply search filter
        return $structuredCollection->filter(function ($item) use ($search)
        {
            // Case-insensitive search on both the key and the value
            return Str::contains(strtolower($item['key']), strtolower($search)) ||
                Str::contains(strtolower($item['value']), strtolower($search));
        });
    }

    /**
     * Find a single translation record by its key (ID).
     *
     * @param string $locale
     * @param string $id The dot-notation key of the translation.
     * @return array|null
     */
    public function find(string $locale, string $id): ?array
    {
        $this->loadTranslations();

        $value = Arr::get($this->translations[$locale] ?? [], $id);

        if ($value === null)
            return null;

        return ['id' => $id, 'key' => $id, 'value' => $value];
    }

    /**
     * Update a translation and write the changes back to the JS file.
     *
     * @param string $locale The language code.
     * @param string $key
     * @param string $newValue
     * @return void
     */
    public function update(string $locale, string $key, string $newValue): void
    {
        $filePath = resource_path("js/lang/{$locale}.js");

        if (!File::exists($filePath)) {
            return;
        }

        $content = File::get($filePath);
        $validJsonString = $this->convertJsObjectToJson($content);
        $translations = json_decode($validJsonString, true);

        // Directly set the new value for the existing key
        Arr::set($translations, $key, $newValue);

        $jsOutput = "export default " . $this->convertArrayToJsObject($translations) . ";\n";
        File::put($filePath, $jsOutput);

        $this->translations = null; // Force a re-read
    }

    /**
     * Loads translations from all .js files in the lang directory.
     * This is the internal method that populates the $this->translations cache.
     */
    private function loadTranslations(): void
    {
        // Use memoization to avoid reading files multiple times per request
        if ($this->translations !== null)
            return;

        $translations = [];
        $langPath = resource_path('js/lang');

        if (!File::isDirectory($langPath))
        {
            $this->translations = [];
            return;
        }

        $files = File::files($langPath);

        foreach ($files as $file) {
            // Ensure we only process .js files
            if (strtolower($file->getExtension()) !== 'js') {
                continue;
            }

            $lang = $file->getFilenameWithoutExtension();
            $content = $file->getContents();

            $validJsonString = $this->convertJsObjectToJson($content);
            $data = json_decode($validJsonString, true);

            // Flatten the array with dot notation for easier searching and display
            $translations[$lang] = Arr::dot($data);
        }

        $this->translations = $translations;
    }

    /**
     * Converts a string containing a JavaScript object literal into a valid JSON string.
     *
     * @param string $jsFileContent
     * @return string
     */
    private function convertJsObjectToJson(string $jsFileContent): string
    {
        // Step 1: Perform initial safe cleanup with regex.
        $string = preg_replace('/^\s*export\s+default\s+/', '', $jsFileContent);
        $string = rtrim(trim($string), ';');
        $string = preg_replace('/\/\*[\s\S]*?\*\/|\/\/.*/', '', $string);
        $string = preg_replace('/,\s*([}\]])/', '$1', $string);

        // Step 2: Tokenize and rebuild the string.
        $length = strlen($string);
        $jsonOutput = '';
        $inString = false;
        $stringDelimiter = '';
        $isKey = true; // We start at the root, expecting a key.

        for ($i = 0; $i < $length; $i++) {
            $char = $string[$i];
            $prevChar = ($i > 0) ? $string[$i - 1] : '';

            if ($inString) {
                // We are inside a string literal.

                if ($char === '\\') {
                    // This is an escape character. We need to look at the next character.
                    $nextChar = $string[$i + 1] ?? '';

                    if ($nextChar === "'") {
                        // Rule 1: Encountered \'. Remove the backslash, keep the apostrophe.
                        $jsonOutput .= "'";
                        $i++; // Crucial: Skip the apostrophe in the next loop iteration.
                    } else {
                        // Rule 2: Encountered \" or \\ etc. Keep the full escape sequence as is.
                        $jsonOutput .= $char . $nextChar;
                        $i++; // Crucial: Skip the character that was just escaped.
                    }

                } elseif ($char === $stringDelimiter) {
                    // This is the end of the string (e.g., the closing ' or ").
                    $inString = false;
                    $jsonOutput .= '"'; // Always close with a double quote for valid JSON.

                } elseif ($char === '"') {
                    // Rule 3: Encountered an unescaped double quote inside a string.
                    // This must be escaped for the final JSON output.
                    $jsonOutput .= '\\"';

                } else {
                    // Any other character (like 'a', 'b', 'c', or an unescaped apostrophe)
                    // is appended directly to the output.
                    $jsonOutput .= $char;
                }
            }
            else {
                // We are outside a string literal.
                switch ($char) {
                    case "'":
                    case '"':
                        $inString = true;
                        $stringDelimiter = $char;
                        $jsonOutput .= '"'; // Always start a JSON string with a double quote.
                        break;
                    case ':':
                        $jsonOutput .= $char;
                        $isKey = false; // The next part will be a value.
                        break;
                    case '{':
                        $jsonOutput .= $char;
                        $isKey = true; // Inside a new object, we expect a key.
                        break;
                    case ',':
                        $jsonOutput .= $char;
                        $isKey = true; // After a comma, we expect a new key.
                        break;
                    case '}':
                    case ']':
                    case ' ':
                    case "\n":
                    case "\r":
                    case "\t":
                        $jsonOutput .= $char; // Append structural and whitespace characters.
                        break;
                    default:
                        // This handles unquoted keys and other values like numbers/booleans.
                        if ($isKey && preg_match('/[a-zA-Z0-9_]/', $char)) {
                            // This is the start of an unquoted key.
                            $key = '';
                            // Read the entire key until a non-alphanumeric character.
                            while ($i < $length && preg_match('/[a-zA-Z0-9_]/', $string[$i])) {
                                $key .= $string[$i];
                                $i++;
                            }
                            $i--; // Go back one character to re-evaluate it in the next loop iteration.
                            $jsonOutput .= '"' . $key . '"'; // Wrap the found key in double quotes.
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
     * Converts a PHP array into a JS object string with unquoted keys.
     *
     * @param array $phpArray
     * @return string
     */
    private function convertArrayToJsObject(array $phpArray): string
    {
        // Encode the array to a nicely formatted, valid JSON string.
        $jsonString = json_encode(
            $phpArray,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        // Unquote the keys.
        $jsString = preg_replace('/^(\s*)"([a-zA-Z0-9_]+)":/m', '$1$2:', $jsonString);

        return $jsString;
    }
}
