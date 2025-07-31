<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ClearFrontendCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'frontend:clear-cache {--rebuild : Rebuild assets after clearing cache}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear frontend cache and optionally rebuild assets';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Clearing frontend cache...');

        $buildPath = public_path('build');

        if (File::exists($buildPath)) {
            File::deleteDirectory($buildPath);
            $this->info('Frontend cache cleared successfully!');
            Log::info('Frontend cache cleared manually');
        } else {
            $this->info('No frontend cache found to clear.');
        }

        if ($this->option('rebuild')) {
            $this->info('Rebuilding frontend assets...');
            $this->call('frontend:rebuild');
        }

        return 0;
    }
}
