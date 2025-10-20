<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class DpdLithuaniaParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/DPD_lithuania.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting DPD Lithuania parcel machine import...');

        // Find DPD shipping company
        $dpd = ShippingCompany::where('name', 'DPD')->first();
        if (!$dpd) {
            $this->command->error('DPD shipping company not found');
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
            if (count($data) < 8) {
                $skipped++;
                continue;
            }

            $id = trim($data[0]);
            $city = trim($data[1]);
            $address = trim($data[2]);
            $zip = trim($data[3]);
            $name = trim($data[4]);
            $location = trim($data[5]);
            $collectionTime = trim($data[6]);
            $workingHours = trim($data[7]);

            // Skip if no name or address
            if (empty($name) || empty($address)) {
                $skipped++;
                continue;
            }

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $name,
                        'country_id' => $lithuania->id,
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
                    $this->command->info("Processed " . ($imported + $updated) . " DPD Lithuania parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$name} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("DPD Lithuania Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}
