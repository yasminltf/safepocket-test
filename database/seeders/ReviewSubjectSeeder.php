<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReviewSubject;

class ReviewSubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Reliability',
                'description' => 'How reliable was the user in meeting the agreed terms of the transaction?',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Communication',
                'description' => 'How well did the user communicate throughout the transaction?',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Quality',
                'description' => 'How satisfied were you with the quality of the product/service?',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Timeliness',
                'description' => 'How timely was the user in completing their part of the transaction?',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($subjects as $subject) {
            ReviewSubject::updateOrCreate(
                ['name' => $subject['name']],
                $subject
            );
        }
    }
}
