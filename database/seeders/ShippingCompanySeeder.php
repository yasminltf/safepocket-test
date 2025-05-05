<?php

namespace Database\Seeders;

use App\Models\ShippingCompany;
use Illuminate\Database\Seeder;

class ShippingCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shippingCompanies = [
            [
                'id' => 1,
                'name' => 'Omniva',
                'slug' => 'omniva',
                'image' => '/images/shipping/omniva.svg',
                'price' => 2.89,
                'description' => 'Omniva shipping service',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Smartpost',
                'slug' => 'smartpost',
                'image' => '/images/shipping/smartpost.svg',
                'price' => 3.04,
                'description' => 'Smartpost shipping service',
                'is_active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Dpd',
                'slug' => 'dpd',
                'image' => '/images/shipping/dpd.svg',
                'price' => 2.49,
                'description' => 'DPD shipping service',
                'is_active' => true,
            ],
        ];

        foreach ($shippingCompanies as $company) {
            ShippingCompany::updateOrCreate(['id' => $company['id']], $company);
        }
    }
} 