<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RebuildFrontendAssets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'frontend:rebuild {--force : Force rebuild even if not needed}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rebuild frontend assets using Vite';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting frontend assets rebuild...');

        $basePath = base_path();
        $command = "cd {$basePath} && npm run build";

        $this->info("Executing: {$command}");

        // Execute the command
        $output = [];
        $returnCode = 0;

        exec($command . ' 2>&1', $output, $returnCode);

        if ($returnCode !== 0) {
            $errorMessage = 'Frontend rebuild failed: ' . implode("\n", $output);
            Log::error($errorMessage);
            $this->error($errorMessage);
            return 1;
        }

        $successMessage = 'Frontend assets rebuilt successfully!';
        Log::info($successMessage);
        $this->info($successMessage);

        return 0;
    }
}
