<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class DpdLatviaParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/dpd_latvia.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting DPD Latvia parcel machine import...');

        // Find DPD shipping company
        $dpd = ShippingCompany::where('name', 'DPD')->first();
        if (!$dpd) {
            $this->command->error('DPD shipping company not found');
            return;
        }

        // Find Latvia country
        $latvia = Country::where('name', 'Latvia')->first();
        if (!$latvia) {
            $this->command->error('Latvia country not found');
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
            if (count($data) < 3) {
                $skipped++;
                continue;
            }

            $name = trim($data[0]);
            $address = trim($data[1]);
            $workingHours = trim($data[2]);

            // Skip if no name or address
            if (empty($name) || empty($address)) {
                $skipped++;
                continue;
            }

            // Parse address to extract city and zip
            $city = '';
            $zip = '';
            
            // Try to extract zip code from address (LV-XXXX format)
            if (preg_match('/\b(LV-\d{4})\b/', $address, $matches)) {
                $zip = $matches[1];
            }
            
            // Try to extract city from address
            $addressParts = explode(',', $address);
            if (count($addressParts) >= 2) {
                // City is usually the second-to-last part before zip
                $city = trim($addressParts[count($addressParts) - 2]);
            }

            // If no city found, try to extract from the last part before zip
            if (empty($city) && !empty($zip)) {
                $addressWithoutZip = str_replace($zip, '', $address);
                $parts = explode(',', $addressWithoutZip);
                if (count($parts) >= 1) {
                    $city = trim(end($parts));
                }
            }

            // Fallback: use first part of address as city if still empty
            if (empty($city)) {
                $city = trim(explode(',', $address)[0]);
            }

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $name,
                        'country_id' => $latvia->id,
                        'shipping_company_id' => $dpd->id,
                    ],
                    [
                        'address' => $address,
                        'city' => $city ?: 'Unknown',
                        'zip' => $zip ?: null,
                        'x_coordinate' => null, // DPD CSV doesn't have coordinates
                        'y_coordinate' => null, // DPD CSV doesn't have coordinates
                        'is_active' => true,
                    ]
                );
                
                if ($parcelMachine->wasRecentlyCreated) {
                    $imported++;
                } else {
                    $updated++;
                }
                
                if (($imported + $updated) % 50 == 0) {
                    $this->command->info("Processed " . ($imported + $updated) . " DPD Latvia parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$name} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("DPD Latvia Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}
