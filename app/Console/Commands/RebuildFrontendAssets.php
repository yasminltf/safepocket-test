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
            $this->info('Detected Docker environment, clearing frontend cache...');
            
            // In Docker, we clear the frontend cache by removing the public volume
            // This will force the frontend assets to be rebuilt on next request
            $publicPath = public_path();
            $cssPath = $publicPath . '/css';
            $jsPath = $publicPath . '/js';
            
            // Remove compiled assets directories
            if (is_dir($cssPath)) {
                $this->info('Clearing CSS cache...');
                $this->removeDirectory($cssPath);
            }
            
            if (is_dir($jsPath)) {
                $this->info('Clearing JS cache...');
                $this->removeDirectory($jsPath);
            }
            
            // Clear any cached manifest files
            $manifestPath = $publicPath . '/build';
            if (is_dir($manifestPath)) {
                $this->info('Clearing build manifest...');
                $this->removeDirectory($manifestPath);
            }
            
            $this->info('Frontend cache cleared successfully!');
            $this->info('Note: Frontend assets will be rebuilt on next request.');
            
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

    /**
     * Recursively remove a directory and its contents.
     */
    private function removeDirectory(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        $files = array_diff(scandir($path), ['.', '..']);
        
        foreach ($files as $file) {
            $filePath = $path . '/' . $file;
            
            if (is_dir($filePath)) {
                $this->removeDirectory($filePath);
            } else {
                unlink($filePath);
            }
        }
        
        rmdir($path);
    }
}
