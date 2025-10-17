<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;
use Illuminate\Support\Facades\Storage;

class VennipakParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/vennipak.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting Vennipak parcel machine import...');

        // Country mapping from CSV codes to database countries
        $countryMapping = [
            'EE' => 'Estonia',
            'LV' => 'Latvia', 
            'LT' => 'Lithuania'
        ];

        // Find or create Vennipak shipping company
        $vennipak = ShippingCompany::firstOrCreate(
            ['name' => 'Vennipak'],
            [
                'slug' => 'vennipak',
                'is_active' => true,
                'requires_address' => false,
                'shipping_fee_required' => false,
                'delivery_time_required' => false,
                'price' => 0,
                'description' => 'Vennipak parcel machine service'
            ]
        );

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
            if (count($data) < 21) {
                $skipped++;
                continue;
            }

            // Map CSV fields based on the structure we observed
            $id = $data[0];
            $name = $data[1];
            $code = $data[2];
            $address = $data[3];
            $city = $data[4];
            $zip = $data[5];
            $countryCode = $data[6];
            $terminal = $data[7];
            $displayName = $data[8];
            $description = $data[9];
            $workingHours = $data[10];
            $contactT = $data[11];
            $lat = $data[12];
            $lng = $data[13];
            $pickUpEnabled = $data[14];
            $codEnabled = $data[15];
            $ldgEnabled = $data[16];
            $sizeLimit = $data[17];
            $type = $data[18];
            $maxHeight = $data[19];
            $maxWidth = $data[20];
            $maxLength = $data[21] ?? null;

            // Skip if no country code or country not supported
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

            // Use display_name if available, otherwise use name
            $parcelMachineName = !empty($displayName) ? $displayName : $name;

            // Create or update parcel machine using updateOrCreate
            try {
                $parcelMachine = ParcelMachine::updateOrCreate(
                    [
                        'name' => $parcelMachineName,
                        'country_id' => $country->id,
                        'shipping_company_id' => $vennipak->id,
                    ],
                    [
                        'address' => $address ?: 'Address not specified',
                        'city' => $city ?: 'Unknown',
                        'zip' => $zip,
                        'x_coordinate' => is_numeric($lng) ? $lng : null, // CSV has lng as x_coordinate
                        'y_coordinate' => is_numeric($lat) ? $lat : null, // CSV has lat as y_coordinate
                        'is_active' => true,
                    ]
                );
                
                if ($parcelMachine->wasRecentlyCreated) {
                    $imported++;
                } else {
                    $updated++;
                }
                
                if (($imported + $updated) % 100 == 0) {
                    $this->command->info("Processed " . ($imported + $updated) . " Vennipak parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to process: {$parcelMachineName} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("Vennipak import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Total processed: " . ($imported + $updated));
    }
}
