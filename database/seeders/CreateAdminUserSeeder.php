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
        $user = User::updateOrCreate(
            ['email' => 'admin@safepocket.eu'],
            [
                'name' => 'admin',
                'username' => 'admin',
                'password' => bcrypt('12345678'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
