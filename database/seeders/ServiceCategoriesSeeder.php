<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class ServiceCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main service categories
        $serviceCategories = [
            [
                'name' => 'Design & Creative',
                'slug' => 'design-creative',
                'icon' => 'fa-solid fa-paintbrush',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Programming & Tech',
                'slug' => 'programming-tech',
                'icon' => 'fa-solid fa-code',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Writing & Translation',
                'slug' => 'writing-translation',
                'icon' => 'fa-solid fa-pen',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => 'fa-solid fa-chart-line',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Business & Consulting',
                'slug' => 'business-consulting',
                'icon' => 'fa-solid fa-briefcase',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Video & Animation',
                'slug' => 'video-animation',
                'icon' => 'fa-solid fa-video',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Music & Audio',
                'slug' => 'music-audio',
                'icon' => 'fa-solid fa-music',
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Lifestyle & Coaching',
                'slug' => 'lifestyle-coaching',
                'icon' => 'fa-solid fa-heart',
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($serviceCategories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Get the main service categories to use their IDs for subcategories
        $designCategory = Category::where('slug', 'design-creative')->first();
        $programmingCategory = Category::where('slug', 'programming-tech')->first();
        $writingCategory = Category::where('slug', 'writing-translation')->first();
        $marketingCategory = Category::where('slug', 'digital-marketing')->first();
        $businessCategory = Category::where('slug', 'business-consulting')->first();
        $videoCategory = Category::where('slug', 'video-animation')->first();
        $musicCategory = Category::where('slug', 'music-audio')->first();
        $lifestyleCategory = Category::where('slug', 'lifestyle-coaching')->first();

        // Create subcategories for Design & Creative
        $designSubcategories = [
            [
                'name' => 'Logo Design',
                'slug' => 'logo-design',
                'icon' => 'fa-solid fa-palette',
                'parent_id' => $designCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Web Design',
                'slug' => 'web-design',
                'icon' => 'fa-solid fa-laptop-code',
                'parent_id' => $designCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Graphic Design',
                'slug' => 'graphic-design',
                'icon' => 'fa-solid fa-image',
                'parent_id' => $designCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'UI/UX Design',
                'slug' => 'ui-ux-design',
                'icon' => 'fa-solid fa-mobile-screen',
                'parent_id' => $designCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($designSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Programming & Tech
        $programmingSubcategories = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'icon' => 'fa-solid fa-globe',
                'parent_id' => $programmingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Mobile App Development',
                'slug' => 'mobile-app-development',
                'icon' => 'fa-solid fa-mobile',
                'parent_id' => $programmingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Database Design',
                'slug' => 'database-design',
                'icon' => 'fa-solid fa-database',
                'parent_id' => $programmingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'DevOps & Cloud',
                'slug' => 'devops-cloud',
                'icon' => 'fa-solid fa-cloud',
                'parent_id' => $programmingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($programmingSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Writing & Translation
        $writingSubcategories = [
            [
                'name' => 'Content Writing',
                'slug' => 'content-writing',
                'icon' => 'fa-solid fa-file-text',
                'parent_id' => $writingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Technical Writing',
                'slug' => 'technical-writing',
                'icon' => 'fa-solid fa-book',
                'parent_id' => $writingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Translation Services',
                'slug' => 'translation-services',
                'icon' => 'fa-solid fa-language',
                'parent_id' => $writingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Copywriting',
                'slug' => 'copywriting',
                'icon' => 'fa-solid fa-pen-fancy',
                'parent_id' => $writingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($writingSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Digital Marketing
        $marketingSubcategories = [
            [
                'name' => 'Social Media Marketing',
                'slug' => 'social-media-marketing',
                'icon' => 'fa-solid fa-share-nodes',
                'parent_id' => $marketingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'SEO Services',
                'slug' => 'seo-services',
                'icon' => 'fa-solid fa-search',
                'parent_id' => $marketingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Email Marketing',
                'slug' => 'email-marketing',
                'icon' => 'fa-solid fa-envelope',
                'parent_id' => $marketingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'PPC Advertising',
                'slug' => 'ppc-advertising',
                'icon' => 'fa-solid fa-bullhorn',
                'parent_id' => $marketingCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($marketingSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Business & Consulting
        $businessSubcategories = [
            [
                'name' => 'Business Strategy',
                'slug' => 'business-strategy',
                'icon' => 'fa-solid fa-chess',
                'parent_id' => $businessCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Financial Consulting',
                'slug' => 'financial-consulting',
                'icon' => 'fa-solid fa-calculator',
                'parent_id' => $businessCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'HR Consulting',
                'slug' => 'hr-consulting',
                'icon' => 'fa-solid fa-users',
                'parent_id' => $businessCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Legal Services',
                'slug' => 'legal-services',
                'icon' => 'fa-solid fa-gavel',
                'parent_id' => $businessCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($businessSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Video & Animation
        $videoSubcategories = [
            [
                'name' => 'Video Editing',
                'slug' => 'video-editing',
                'icon' => 'fa-solid fa-scissors',
                'parent_id' => $videoCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Animation',
                'slug' => 'animation',
                'icon' => 'fa-solid fa-film',
                'parent_id' => $videoCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Motion Graphics',
                'slug' => 'motion-graphics',
                'icon' => 'fa-solid fa-play',
                'parent_id' => $videoCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Live Streaming',
                'slug' => 'live-streaming',
                'icon' => 'fa-solid fa-broadcast-tower',
                'parent_id' => $videoCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($videoSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Music & Audio
        $musicSubcategories = [
            [
                'name' => 'Music Production',
                'slug' => 'music-production',
                'icon' => 'fa-solid fa-microphone',
                'parent_id' => $musicCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Audio Editing',
                'slug' => 'audio-editing',
                'icon' => 'fa-solid fa-volume-high',
                'parent_id' => $musicCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Voice Over',
                'slug' => 'voice-over',
                'icon' => 'fa-solid fa-microphone-lines',
                'parent_id' => $musicCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Podcast Production',
                'slug' => 'podcast-production',
                'icon' => 'fa-solid fa-podcast',
                'parent_id' => $musicCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($musicSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }

        // Create subcategories for Lifestyle & Coaching
        $lifestyleSubcategories = [
            [
                'name' => 'Life Coaching',
                'slug' => 'life-coaching',
                'icon' => 'fa-solid fa-lightbulb',
                'parent_id' => $lifestyleCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Fitness Training',
                'slug' => 'fitness-training',
                'icon' => 'fa-solid fa-dumbbell',
                'parent_id' => $lifestyleCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Nutrition Consulting',
                'slug' => 'nutrition-consulting',
                'icon' => 'fa-solid fa-apple-whole',
                'parent_id' => $lifestyleCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
            [
                'name' => 'Personal Styling',
                'slug' => 'personal-styling',
                'icon' => 'fa-solid fa-tshirt',
                'parent_id' => $lifestyleCategory->id,
                'type' => 'service',
                'is_active' => true,
            ],
        ];

        foreach ($lifestyleSubcategories as $subcategory) {
            Category::updateOrCreate(
                ['slug' => $subcategory['slug']],
                $subcategory
            );
        }
    }
}
