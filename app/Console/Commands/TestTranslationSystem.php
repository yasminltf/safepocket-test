<?php

namespace App\Console\Commands;

use App\Services\TranslationRepository;
use Illuminate\Console\Command;

class TestTranslationSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translation:test {locale=en} {key=test.key} {value=Test Value}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the translation system by updating a key and triggering rebuild';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locale = $this->argument('locale');
        $key = $this->argument('key');
        $value = $this->argument('value');

        $this->info("Testing translation system...");
        $this->info("Locale: {$locale}");
        $this->info("Key: {$key}");
        $this->info("Value: {$value}");

        $repository = app(TranslationRepository::class);

        // Check if the key exists
        $existing = $repository->find($locale, $key);

        if ($existing) {
            $this->info("Key exists with current value: {$existing['value']}");
        } else {
            $this->info("Key does not exist, will be created");
        }

        // Update the translation
        $this->info("Updating translation...");
        $repository->update($locale, $key, $value);

        // Verify the update
        $updated = $repository->find($locale, $key);

        if ($updated && $updated['value'] === $value) {
            $this->info("✓ Translation updated successfully!");
            $this->info("✓ Frontend rebuild job has been queued");
        } else {
            $this->error("✗ Translation update failed!");
            return 1;
        }

        $this->info("\nTo see the changes in the frontend:");
        $this->info("1. Wait for the rebuild job to complete (check queue)");
        $this->info("2. Or manually rebuild: php artisan frontend:rebuild");
        $this->info("3. Clear browser cache and refresh the page");

        return 0;
    }
}
