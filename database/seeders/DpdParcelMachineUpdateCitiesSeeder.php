<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParcelMachine;
use App\Models\ShippingCompany;
use App\Models\Country;

class DpdParcelMachineUpdateCitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $updateCsvPath = storage_path('app/private/estonia-dpd-update-cities.csv');
        $sourceCsvPath = storage_path('app/private/dpd_parcel_machines_estonia.csv');

        if (!file_exists($updateCsvPath)) {
            $this->command->error('Update CSV file not found at: ' . $updateCsvPath);
            return;
        }

        if (!file_exists($sourceCsvPath)) {
            $this->command->error('Source CSV file not found at: ' . $sourceCsvPath);
            return;
        }

        $this->command->info('Starting DPD parcel machine city update (Estonia)...');

        $dpd = ShippingCompany::where('name', 'DPD')->first();
        if (!$dpd) {
            $this->command->error('DPD shipping company not found');
            return;
        }

        $estonia = Country::where('name', 'Estonia')->first();
        if (!$estonia) {
            $this->command->error('Estonia country not found');
            return;
        }

        $lockerIdToName = $this->buildLockerIdToNameMap($sourceCsvPath);
        if (empty($lockerIdToName)) {
            $this->command->error('Failed to build locker ID map from source CSV');
            return;
        }

        $handle = fopen($updateCsvPath, 'r');
        if (!$handle) {
            $this->command->error('Could not open update CSV file');
            return;
        }

        // Skip header row
        fgetcsv($handle, 0, ',');

        $updated = 0;
        $skipped = 0;
        $missing = 0;

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) < 3) {
                $skipped++;
                continue;
            }

            $lockerId = $this->sanitizeCsvValue($data[0]);
            $city = $this->sanitizeCsvValue($data[1]);
            $zip = $this->sanitizeCsvValue($data[2]);

            if (empty($lockerId) || empty($city)) {
                $skipped++;
                continue;
            }

            $name = $lockerIdToName[$lockerId] ?? null;
            if (!$name) {
                $missing++;
                continue;
            }

            $parcelMachine = ParcelMachine::where('shipping_company_id', $dpd->id)
                ->where('country_id', $estonia->id)
                ->where('name', $name)
                ->first();

            if (!$parcelMachine) {
                $missing++;
                continue;
            }

            if (!$this->cityLooksNumeric($parcelMachine->city, $parcelMachine->zip)) {
                $skipped++;
                continue;
            }

            $parcelMachine->update([
                'city' => $city,
            ]);

            $updated++;

            if ($updated % 50 === 0) {
                $this->command->info("Updated {$updated} parcel machines...");
            }
        }

        fclose($handle);

        $this->command->info('DPD city update completed!');
        $this->command->info("Updated: {$updated}");
        $this->command->info("Skipped: {$skipped}");
        $this->command->info("Missing (no mapping/record): {$missing}");
    }

    private function buildLockerIdToNameMap(string $csvPath): array
    {
        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            return [];
        }

        // Skip header row
        fgetcsv($handle, 0, ',');

        $map = [];

        while (($data = fgetcsv($handle, 0, ',')) !== false) {
            if (count($data) < 5) {
                continue;
            }

            $name = $this->sanitizeCsvValue($data[0]);
            $lockerId = $this->sanitizeCsvValue($data[4]);

            if (!empty($lockerId) && !empty($name)) {
                $map[$lockerId] = $name;
            }
        }

        fclose($handle);

        return $map;
    }

    private function sanitizeCsvValue(?string $value): string
    {
        $value = $value ?? '';
        $value = preg_replace('/^\xEF\xBB\xBF/', '', $value);
        return trim($value);
    }

    private function cityLooksNumeric(?string $city, ?string $zip): bool
    {
        $city = trim((string) $city);
        $zip = trim((string) $zip);

        if ($city === '') {
            return false;
        }

        if (preg_match('/^\d+$/', $city)) {
            return true;
        }

        if ($zip !== '' && $city === $zip) {
            return true;
        }

        // Covers cases like "30321 Ida-Virumaa"
        if (preg_match('/^\d{5}\b/', $city)) {
            return true;
        }

        return false;
    }
}
