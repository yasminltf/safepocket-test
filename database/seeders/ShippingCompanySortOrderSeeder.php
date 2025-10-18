<?php

namespace Database\Seeders;

use App\Models\ShippingCompany;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShippingCompanySortOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all shipping companies ordered by their current sort_order, then by name, then by id
        $shippingCompanies = ShippingCompany::orderBy('sort_order')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        // Update each shipping company with a sequential sort order
        foreach ($shippingCompanies as $index => $company) {
            $company->update(['sort_order' => $index + 1]);
        }

        $this->command->info("Updated sort order for {$shippingCompanies->count()} shipping companies.");
    }
}
