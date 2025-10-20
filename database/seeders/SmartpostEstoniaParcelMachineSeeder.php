<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class SmartpostEstoniaParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/smartpost_estonia.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting SmartPost Estonia parcel machine import...');

        // Find SmartPost shipping company
        $smartpost = ShippingCompany::where('name', 'SmartPost')->first();
        if (!$smartpost) {
            $this->command->error('SmartPost shipping company not found');
            return;
        }

        // Find Estonia country
        $estonia = Country::where('name', 'Estonia')->first();
        if (!$estonia) {
            $this->command->error('Estonia country not found');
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
            if (count($data) < 2) {
                $skipped++;
                continue;
            }

            $region = trim($data[0]);
            $location = trim($data[1]);

            // Skip if no location or region
            if (empty($location) || empty($region)) {
                $skipped++;
                continue;
            }

            // Use location as name and region as city
            $name = $location;
            $city = $region;

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $name,
                        'country_id' => $estonia->id,
                        'shipping_company_id' => $smartpost->id,
                    ],
                    [
                        'address' => $location, // Use location as address since no specific address provided
                        'city' => $city,
                        'zip' => null, // No zip code in CSV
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
                    $this->command->info("Processed " . ($imported + $updated) . " SmartPost Estonia parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$name} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("SmartPost Estonia Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}
