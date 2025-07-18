<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SetupFirebaseServiceAccount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'firebase:setup-service-account {--json=} {--file=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set up Firebase service account credentials for push notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔥 Firebase Service Account Setup');
        $this->line('');

        // Check if service account is already configured
        if (config('services.firebase.service_account_json') || 
            config('services.firebase.service_account_path') ||
            Storage::exists(config('services.firebase.service_account_storage_path'))) {
            
            $this->warn('Service account appears to be already configured.');
            if (!$this->confirm('Do you want to reconfigure it?')) {
                return 0;
            }
        }

        $this->info('To get your service account credentials:');
        $this->line('1. Go to Firebase Console: https://console.firebase.google.com/');
        $this->line('2. Select your project: safepocket-95a03');
        $this->line('3. Go to Project Settings → Service Accounts');
        $this->line('4. Click "Generate new private key"');
        $this->line('5. Download the JSON file');
        $this->line('');

        $method = $this->choice(
            'How would you like to provide the service account credentials?',
            ['json-string' => 'Paste JSON content', 'file-path' => 'Provide file path', 'upload-file' => 'Upload JSON file']
        );

        $serviceAccountData = null;

        switch ($method) {
            case 'json-string':
                $serviceAccountData = $this->handleJsonString();
                break;
            case 'file-path':
                $serviceAccountData = $this->handleFilePath();
                break;
            case 'upload-file':
                $serviceAccountData = $this->handleFileUpload();
                break;
        }

        if (!$serviceAccountData) {
            $this->error('Failed to get service account data');
            return 1;
        }

        // Validate the service account data
        if (!$this->validateServiceAccount($serviceAccountData)) {
            $this->error('Invalid service account data');
            return 1;
        }

        // Store the service account data
        $this->storeServiceAccount($serviceAccountData);

        $this->info('✅ Service account configured successfully!');
        $this->line('');
        $this->info('You can now test push notifications with:');
        $this->line('sail artisan push:test 3');
        
        return 0;
    }

    private function handleJsonString()
    {
        $this->info('Paste your service account JSON content (press Enter twice when done):');
        $jsonContent = '';
        
        while (true) {
            $line = $this->ask('');
            if (empty($line)) {
                break;
            }
            $jsonContent .= $line . "\n";
        }

        $data = json_decode($jsonContent, true);
        if (!$data) {
            $this->error('Invalid JSON content');
            return null;
        }

        return $data;
    }

    private function handleFilePath()
    {
        $filePath = $this->ask('Enter the path to your service account JSON file:');
        
        if (!file_exists($filePath)) {
            $this->error('File not found: ' . $filePath);
            return null;
        }

        $data = json_decode(file_get_contents($filePath), true);
        if (!$data) {
            $this->error('Invalid JSON file');
            return null;
        }

        return $data;
    }

    private function handleFileUpload()
    {
        $this->info('Please place your service account JSON file in the project root directory.');
        $fileName = $this->ask('Enter the filename (e.g., service-account.json):');
        
        $filePath = base_path($fileName);
        if (!file_exists($filePath)) {
            $this->error('File not found: ' . $filePath);
            return null;
        }

        $data = json_decode(file_get_contents($filePath), true);
        if (!$data) {
            $this->error('Invalid JSON file');
            return null;
        }

        // Move file to storage
        $storagePath = config('services.firebase.service_account_storage_path');
        Storage::put($storagePath, file_get_contents($filePath));
        
        $this->info('File uploaded to: ' . $storagePath);
        
        return $data;
    }

    private function validateServiceAccount($data)
    {
        $requiredFields = ['type', 'project_id', 'private_key_id', 'private_key', 'client_email', 'client_id'];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                $this->error("Missing required field: {$field}");
                return false;
            }
        }

        if ($data['type'] !== 'service_account') {
            $this->error('Invalid service account type');
            return false;
        }

        if ($data['project_id'] !== 'safepocket-95a03') {
            $this->warn('Project ID mismatch. Expected: safepocket-95a03, Got: ' . $data['project_id']);
            if (!$this->confirm('Continue anyway?')) {
                return false;
            }
        }

        return true;
    }

    private function storeServiceAccount($data)
    {
        // Store as JSON string in environment
        $jsonString = json_encode($data);
        
        $this->info('Add this to your .env file:');
        $this->line('');
        $this->line('FIREBASE_SERVICE_ACCOUNT_JSON=\'' . addslashes($jsonString) . '\'');
        $this->line('');
        
        if ($this->confirm('Would you like me to add this to your .env file automatically?')) {
            $envPath = base_path('.env');
            $envContent = file_get_contents($envPath);
            
            // Remove existing FIREBASE_SERVICE_ACCOUNT_JSON line if it exists
            $envContent = preg_replace('/FIREBASE_SERVICE_ACCOUNT_JSON=.*\n?/', '', $envContent);
            
            // Add new line
            $envContent .= "\nFIREBASE_SERVICE_ACCOUNT_JSON='" . addslashes($jsonString) . "'\n";
            
            file_put_contents($envPath, $envContent);
            $this->info('✅ Added to .env file');
        }
    }
}
