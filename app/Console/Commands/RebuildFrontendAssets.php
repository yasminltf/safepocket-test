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

        // Check if we're running in Docker environment
        if (file_exists('/.dockerenv') || getenv('DOCKER_ENV')) {
            $this->info('Detected Docker environment, running deploy script...');
            
            // Run the deploy script which handles frontend cache clearing
            $deployScriptPath = base_path('deploy.sh');
            
            if (!file_exists($deployScriptPath)) {
                $errorMessage = 'Deploy script not found at: ' . $deployScriptPath;
                Log::error($errorMessage);
                $this->error($errorMessage);
                return 1;
            }
            
            $this->info('Executing deploy script...');
            
            // Execute the deploy script
            $output = [];
            $returnCode = 0;
            
            exec("bash {$deployScriptPath} 2>&1", $output, $returnCode);
            
            if ($returnCode !== 0) {
                $errorMessage = 'Deploy script failed: ' . implode("\n", $output);
                Log::error($errorMessage);
                $this->error($errorMessage);
                return 1;
            }
            
            $this->info('Deploy script executed successfully!');
            $this->info('Frontend cache cleared and services restarted.');
            
        } else {
            // Local development environment
            $this->info('Detected local environment, running npm build...');
            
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
        }

        $successMessage = 'Frontend assets rebuild completed successfully!';
        Log::info($successMessage);
        $this->info($successMessage);

        return 0;
    }


}
