<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SupportPriority;

class SupportPrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SupportPriority::create(['name' => 'High']);
        SupportPriority::create(['name' => 'Medium']);
        SupportPriority::create(['name' => 'Low']);
    }
}
