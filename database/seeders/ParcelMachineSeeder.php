<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;
use Illuminate\Support\Facades\Storage;

class ParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/parcel-machines-locations.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting parcel machine import...');

        // Country mapping from CSV codes to database countries
        $countryMapping = [
            'EE' => 'Estonia',
            'LV' => 'Latvia', 
            'LT' => 'Lithuania'
        ];

        // Find Omniva shipping company
        $omniva = ShippingCompany::where('name', 'Omniva')->first();
        if (!$omniva) {
            $this->command->error('Omniva shipping company not found');
            return;
        }

        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            $this->command->error('Could not open CSV file');
            return;
        }

        // Skip header row
        fgetcsv($handle, 0, ';');

        $imported = 0;
        $skipped = 0;
        $updated = 0;

        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            if (count($data) < 15) {
                $skipped++;
                continue;
            }

            $zip = $data[0];
            $name = $data[1];
            $type = $data[2];
            $countryCode = $data[3];
            $a1Name = $data[4];
            $a2Name = $data[5];
            $a3Name = $data[6];
            $a4Name = $data[7];
            $a5Name = $data[8];
            $a6Name = $data[9];
            $a7Name = $data[10];
            $a8Name = $data[11];
            $xCoordinate = $data[12];
            $yCoordinate = $data[13];

            // Skip if no country code
            if (empty($countryCode) || !isset($countryMapping[$countryCode])) {
                $skipped++;
                continue;
            }

            // Find country
            $country = Country::where('name', $countryMapping[$countryCode])->first();
            if (!$country) {
                $this->command->warn("Country not found: {$countryMapping[$countryCode]}");
                $skipped++;
                continue;
            }

            // Build address from available fields
            $addressParts = array_filter([
                $a4Name, // Street
                $a5Name, // Additional address info
                $a6Name, // More address info
                $a7Name, // Even more address info
                $a8Name  // Final address info
            ]);
            
            $address = implode(', ', $addressParts);
            $city = $a2Name ?: $a1Name; // Use region as city if city not available

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $name,
                        'country_id' => $country->id,
                        'shipping_company_id' => $omniva->id,
                    ],
                    [
                        'address' => $address ?: 'Address not specified',
                        'city' => $city ?: 'Unknown',
                        'zip' => $zip,
                        'x_coordinate' => is_numeric($xCoordinate) ? $xCoordinate : null,
                        'y_coordinate' => is_numeric($yCoordinate) ? $yCoordinate : null,
                        'is_active' => true,
                    ]
                );
                
                if ($parcelMachine->wasRecentlyCreated) {
                    $imported++;
                } else {
                    $updated++;
                }
                
                if (($imported + $updated) % 100 == 0) {
                    $this->command->info("Processed " . ($imported + $updated) . " parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$name} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}