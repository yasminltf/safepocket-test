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
        $csvPath = storage_path('app/private/smartpost_estonia_new.csv');
        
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

        // Delete all existing SmartPost Estonia parcel machines
        $deletedCount = ParcelMachine::where('shipping_company_id', $smartpost->id)
            ->where('country_id', $estonia->id)
            ->delete();
        
        $this->command->info("Deleted {$deletedCount} existing SmartPost Estonia parcel machines");

        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            $this->command->error('Could not open CSV file');
            return;
        }

        // Skip header row
        fgetcsv($handle, 0, ',');

        $imported = 0;
        $skipped = 0;
        $currentCity = null;

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            // Check if this is a city header row (has no ID in first column, but has name in second column)
            if (empty($data[0]) && !empty($data[1]) && empty($data[2]) && empty($data[3])) {
                $currentCity = trim($data[1]);
                $this->command->info("Processing city: {$currentCity}");
                continue;
            }

            // Skip rows that don't have required data
            if (empty($data[0]) || empty($data[1])) {
                $skipped++;
                continue;
            }

            $id = trim($data[0]);
            $fullName = trim($data[1]);
            $openingHours = isset($data[2]) ? trim($data[2]) : null;

            // Skip if no name
            if (empty($fullName)) {
                $skipped++;
                continue;
            }

            // Extract city from the name if we don't have a current city
            $city = $this->extractCity($fullName, $currentCity);
            
            // Extract address from the name (text after the last comma)
            $address = $this->extractAddress($fullName);

            // Create parcel machine
            try {
                ParcelMachine::create([
                    'name' => $fullName,
                    'address' => $address,
                    'city' => $city,
                    'zip' => null, // No zip code in CSV
                    'country_id' => $estonia->id,
                    'shipping_company_id' => $smartpost->id,
                    'x_coordinate' => null, // SmartPost CSV doesn't have coordinates
                    'y_coordinate' => null, // SmartPost CSV doesn't have coordinates
                    'is_active' => true,
                ]);
                
                $imported++;
                
                if ($imported % 50 == 0) {
                    $this->command->info("Imported {$imported} SmartPost Estonia parcel machines...");
                }
                
            } catch (\Exception $e) {
                $this->command->warn("Failed to import: {$fullName} - " . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        $this->command->info("SmartPost Estonia Import completed!");
        $this->command->info("Imported: {$imported}");
        $this->command->info("Skipped: {$skipped}");
    }

    /**
     * Extract city from the parcel machine name
     */
    private function extractCity(string $fullName, ?string $currentCity): string
    {
        // If we have a current city from the CSV structure, use it
        if ($currentCity) {
            return $currentCity;
        }

        // Try to extract city from the address (text after last comma)
        if (preg_match('/,\s*([^,]+)$/', $fullName, $matches)) {
            return trim($matches[1]);
        }

        // Fallback: try to get first word from the name
        $parts = explode(' ', $fullName);
        return $parts[0] ?? 'Unknown';
    }

    /**
     * Extract address from the parcel machine name
     */
    private function extractAddress(string $fullName): string
    {
        // Try to extract the address part (text between parentheses and last comma)
        // Example: "Ääsmäe Meie kpl pakimajake (klahvistikuga)Pärtlemäe tee 1, Ääsmäe"
        // Should extract: "Pärtlemäe tee 1"
        
        // Remove the "(klahvistikuga)" part
        $cleanName = preg_replace('/\(klahvistikuga\)/', '', $fullName);
        
        // Try to find address pattern (text between location name and last comma)
        if (preg_match('/([A-ZÕÄÖÜ][^\,]+),\s*[^,]+$/', $cleanName, $matches)) {
            return trim($matches[1]);
        }

        // Fallback: return the full name
        return $fullName;
    }
}
