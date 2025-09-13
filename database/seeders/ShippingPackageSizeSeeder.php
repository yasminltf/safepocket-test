<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ShippingCompany;
use App\Models\ShippingPackageSize;

class ShippingPackageSizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing shipping companies
        $smartpost = ShippingCompany::where('slug', 'smartpost')->first();
        $omniva = ShippingCompany::where('slug', 'omniva')->first();
        $dpd = ShippingCompany::where('slug', 'dpd')->first();
        $venipak = ShippingCompany::where('slug', 'venipak')->first();

        // Create package sizes for SmartPost
        if ($smartpost) {
            $smartpostSizes = [
                ['name' => 'XS', 'dimensions' => '5cm x 34cm x 42cm', 'price' => 2.64, 'sort_order' => 1],
                ['name' => 'S', 'dimensions' => '12cm x 34cm x 42cm', 'price' => 3.04, 'sort_order' => 2],
                ['name' => 'M', 'dimensions' => '20cm x 34cm x 42cm', 'price' => 4.05, 'sort_order' => 3],
                ['name' => 'L', 'dimensions' => '34cm x 36cm x 42cm', 'price' => 4.97, 'sort_order' => 4],
                ['name' => 'XL', 'dimensions' => '60cm x 36cm x 60cm', 'price' => 6.60, 'sort_order' => 5],
            ];

            foreach ($smartpostSizes as $size) {
                ShippingPackageSize::create([
                    'shipping_company_id' => $smartpost->id,
                    'name' => $size['name'],
                    'dimensions' => $size['dimensions'],
                    'price' => $size['price'],
                    'is_active' => true,
                    'sort_order' => $size['sort_order'],
                ]);
            }
        }

        // Create package sizes for Omniva
        if ($omniva) {
            $omnivaSizes = [
                ['name' => 'XS', 'dimensions' => '5cm x 38cm x 64cm', 'price' => 2.49, 'sort_order' => 1],
                ['name' => 'S', 'dimensions' => '9cm x 38cm x 64cm', 'price' => 2.89, 'sort_order' => 2],
                ['name' => 'M', 'dimensions' => '19cm x 38cm x 64cm', 'price' => 3.91, 'sort_order' => 3],
                ['name' => 'L', 'dimensions' => '39cm x 38cm x 64cm', 'price' => 4.87, 'sort_order' => 4],
//                ['name' => '?', 'dimensions' => 'Custom size', 'price' => 5.65, 'sort_order' => 5],
            ];

            foreach ($omnivaSizes as $size) {
                ShippingPackageSize::create([
                    'shipping_company_id' => $omniva->id,
                    'name' => $size['name'],
                    'dimensions' => $size['dimensions'],
                    'price' => $size['price'],
                    'is_active' => true,
                    'sort_order' => $size['sort_order'],
                ]);
            }
        }

        // Create package sizes for DPD
        if ($dpd) {
            $dpdSizes = [
                ['name' => 'XS', 'dimensions' => '8cm x 18cm x 61cm', 'price' => 2.15, 'sort_order' => 1],
                ['name' => 'S', 'dimensions' => '8cm x 43cm x 61cm', 'price' => 2.49, 'sort_order' => 2],
                ['name' => 'M', 'dimensions' => '17cm x 43cm x 61cm', 'price' => 3.97, 'sort_order' => 3],
                ['name' => 'L', 'dimensions' => '36cm x 43cm x 61cm', 'price' => 4.95, 'sort_order' => 4],
            ];

            foreach ($dpdSizes as $size) {
                ShippingPackageSize::create([
                    'shipping_company_id' => $dpd->id,
                    'name' => $size['name'],
                    'dimensions' => $size['dimensions'],
                    'price' => $size['price'],
                    'is_active' => true,
                    'sort_order' => $size['sort_order'],
                ]);
            }
        }

        // Create package sizes for Venipak
        if ($venipak) {
            $venipakSizes = [
                ['name' => 'XS', 'dimensions' => '9.5cm x 16.7cm x 61cm', 'price' => 1.99, 'sort_order' => 1],
                ['name' => 'S', 'dimensions' => '9.5cm x 39.5cm x 61cm', 'price' => 2.39, 'sort_order' => 2],
                ['name' => 'M', 'dimensions' => '20cm x 39.5cm x 61cm', 'price' => 2.99, 'sort_order' => 3],
                ['name' => 'L', 'dimensions' => '41cm x 39.5cm x 61cm', 'price' => 3.99, 'sort_order' => 4],
            ];

            foreach ($venipakSizes as $size) {
                ShippingPackageSize::create([
                    'shipping_company_id' => $venipak->id,
                    'name' => $size['name'],
                    'dimensions' => $size['dimensions'],
                    'price' => $size['price'],
                    'is_active' => true,
                    'sort_order' => $size['sort_order'],
                ]);
            }
        }
    }
}
