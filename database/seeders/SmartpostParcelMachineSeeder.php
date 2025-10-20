<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class SmartpostParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/smartpost_lithuania.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting SmartPost parcel machine import...');

        // Find SmartPost shipping company
        $smartpost = ShippingCompany::where('name', 'SmartPost')->first();
        if (!$smartpost) {
            $this->command->error('SmartPost shipping company not found');
            return;
        }

        // Find Lithuania country
        $lithuania = Country::where('name', 'Lithuania')->first();
        if (!$lithuania) {
            $this->command->error('Lithuania country not found');
            return;
        }

        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            $this->command->error('Could not open CSV file');
            return;
        }

        // Skip header row
        fgetcsv($handle, 0, ',');

        $imported = 0;
        $skipped = 0;
        $updated = 0;

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) < 4) {
                $skipped++;
                continue;
            }

            $name = trim($data[0]);
            $address = trim($data[1]);
            $city = trim($data[2]);
            $collectionTime = trim($data[3]);

            // Skip if no name or address
            if (empty($name) || empty($address)) {
                $skipped++;
                continue;
            }

            // Extract zip code from address if present
            $zip = '';
            if (preg_match('/\b(\d{5})\b/', $address, $matches)) {
                $zip = $matches[1];
            }

            // Clean up city name (remove extra info after comma)
            $city = trim(explode(',', $city)[0]);

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $name,
                        'country_id' => $lithuania->id,
                        'shipping_company_id' => $smartpost->id,
                    ],
                    [
                        'address' => $address,
                        'city' => $city ?: 'Unknown',
                        'zip' => $zip ?: null,
                        'x_coordinate' => null, // SmartPost CSV doesn't have coordinates
                        'y_coordinate' => null, // SmartPost CSV doesn't have coordinates
                        'is_active' => true,
                    ]
                );
                
                if ($parcelMachine->wasRecentlyCreated) {
                    $imported++;
                } else {
                    $updated++;
                }
                
                if (($imported + $updated) % 50 == 0) {
                    $this->command->info("Processed " . ($imported + $updated) . " SmartPost parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$name} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("SmartPost Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}
