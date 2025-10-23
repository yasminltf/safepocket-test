<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class SmartpostLatviaParcelMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = storage_path('app/private/latvia-smartpost.csv');
        
        if (!file_exists($csvPath)) {
            $this->command->error('CSV file not found at: ' . $csvPath);
            return;
        }

        $this->command->info('Starting SmartPost Latvia parcel machine import...');

        // Find SmartPost shipping company
        $smartpost = ShippingCompany::where('name', 'SmartPost')->first();
        if (!$smartpost) {
            $this->command->error('SmartPost shipping company not found');
            return;
        }

        // Find Latvia country
        $latvia = Country::where('name', 'Latvia')->first();
        if (!$latvia) {
            $this->command->error('Latvia country not found');
            return;
        }

        // Delete all existing SmartPost Latvia parcel machines
        $deletedCount = ParcelMachine::where('shipping_company_id', $smartpost->id)
            ->where('country_id', $latvia->id)
            ->delete();
        
        $this->command->info("Deleted {$deletedCount} existing SmartPost Latvia parcel machines");

        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            $this->command->error('Could not open CSV file');
            return;
        }

        // Skip header row
        fgetcsv($handle, 0, ';');

        $imported = 0;
        $skipped = 0;

        while (($data = fgetcsv($handle, 0, ';')) !== false) {
            // Skip rows that don't have required data
            if (empty($data[0]) || empty($data[11])) { // id and publicName
                $skipped++;
                continue;
            }

            $id = trim($data[0]);
            $publicName = trim($data[11]);
            $address = trim($data[4]);
            $streetName = trim($data[5]);
            $streetNumber = trim($data[6]);
            $postalCode = trim($data[7]);
            $municipality = trim($data[9]);
            $latitude = !empty($data[15]) ? (float) $data[15] : null;
            $longitude = !empty($data[16]) ? (float) $data[16] : null;
            $availability = trim($data[14]);

            // Skip if no public name
            if (empty($publicName)) {
                $skipped++;
                continue;
            }

            // Build full address
            $fullAddress = $this->buildAddress($address, $streetName, $streetNumber, $postalCode);

            // Create parcel machine
            try {
                ParcelMachine::create([
                    'name' => $publicName,
                    'address' => $fullAddress,
                    'city' => $municipality,
                    'zip' => $postalCode,
                    'country_id' => $latvia->id,
                    'shipping_company_id' => $smartpost->id,
                    'x_coordinate' => $longitude, // Note: longitude is x-coordinate
                    'y_coordinate' => $latitude,  // Note: latitude is y-coordinate
                    'is_active' => true,
                ]);
                
                $imported++;
                
                if ($imported % 50 == 0) {
                    $this->command->info("Imported {$imported} SmartPost Latvia parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to import: {$publicName} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("SmartPost Latvia Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Skipped: {$skipped}");
    }

    /**
     * Build full address from components
     */
    private function buildAddress(string $address, string $streetName, string $streetNumber, string $postalCode): string
    {
        $parts = [];
        
        if (!empty($address)) {
            $parts[] = $address;
        }
        
        if (!empty($streetName)) {
            $streetPart = $streetName;
            if (!empty($streetNumber)) {
                $streetPart .= ' ' . $streetNumber;
            }
            $parts[] = $streetPart;
        }
        
        if (!empty($postalCode)) {
            $parts[] = $postalCode;
        }
        
        return implode(', ', array_filter($parts));
    }
}
