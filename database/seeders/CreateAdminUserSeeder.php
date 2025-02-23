<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Skhammari',
            'username' => 'skhammari',
            'email' => 'skhammari@safepocket.eu',
            'password' => bcrypt('12345678'),
        ]);

        $user2 = User::factory()->create([
            'name' => 'Hamed',
            'username' => 'hamed',
            'email' => 'hamed@safepocket.eu',
            'password' => bcrypt('12345678'),
        ]);
    }
}
