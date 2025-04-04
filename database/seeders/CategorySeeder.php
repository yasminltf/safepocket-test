<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'icon' => 'fa-solid fa-laptop',
                'is_active' => true,
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'icon' => 'fa-solid fa-shirt',
                'is_active' => true,
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'icon' => 'fa-solid fa-book',
                'is_active' => true,
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'icon' => 'fa-solid fa-house',
                'is_active' => true,
            ],
            // [
            //     'name' => 'Toys & Games',
            //     'slug' => 'toys-games',
            //     'icon' => 'fa-solid fa-gamepad',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Sports & Outdoors',
            //     'slug' => 'sports-outdoors',
            //     'icon' => 'fa-solid fa-baseball',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Health & Beauty',
            //     'slug' => 'health-beauty',
            //     'icon' => 'fa-solid fa-spa',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Automotive',
            //     'slug' => 'automotive',
            //     'icon' => 'fa-solid fa-car',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Jewelry & Watches',
            //     'slug' => 'jewelry-watches',
            //     'icon' => 'fa-solid fa-ring',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Art & Collectibles',
            //     'slug' => 'art-collectibles',
            //     'icon' => 'fa-solid fa-paintbrush',
            //     'is_active' => true,
            // ],
            // [
            //     'name' => 'Music & Instruments',
            //     'slug' => 'music-instruments',
            //     'icon' => 'fa-solid fa-music',
            //     'is_active' => true,
            // ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create subcategories for Electronics
        $electronicsSubcategories = [
            [
                'name' => 'Computers & Laptops',
                'slug' => 'computers-laptops',
                'icon' => 'fa-solid fa-laptop',
                'parent_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Smartphones & Tablets',
                'slug' => 'smartphones-tablets',
                'icon' => 'fa-solid fa-mobile-screen',
                'parent_id' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Gaming Consoles',
                'slug' => 'gaming-consoles',
                'icon' => 'fa-solid fa-gamepad',
                'parent_id' => 1,
                'is_active' => true,
            ],
        ];

        foreach ($electronicsSubcategories as $subcategory) {
            Category::create($subcategory);
        }

        // Create subcategories for Clothing
        $clothingSubcategories = [
            [
                'name' => 'Men\'s Clothing',
                'slug' => 'mens-clothing',
                'icon' => 'fa-solid fa-person',
                'parent_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Women\'s Clothing',
                'slug' => 'womens-clothing',
                'icon' => 'fa-solid fa-person-dress',
                'parent_id' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Children\'s Clothing',
                'slug' => 'childrens-clothing',
                'icon' => 'fa-solid fa-child',
                'parent_id' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($clothingSubcategories as $subcategory) {
            Category::create($subcategory);
        }

        // Create subcategories for Books
        $booksSubcategories = [
            [
                'name' => 'Fiction',
                'slug' => 'fiction',
                'icon' => 'fa-solid fa-book-open',
                'parent_id' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Non-Fiction',
                'slug' => 'non-fiction',
                'icon' => 'fa-solid fa-book-bookmark',
                'parent_id' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($booksSubcategories as $subcategory) {
            Category::create($subcategory);
        }

        // Create subcategories for Home & Garden
        $homeGardenSubcategories = [
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'icon' => 'fa-solid fa-couch',
                'parent_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Home Decor',
                'slug' => 'home-decor',
                'icon' => 'fa-solid fa-house-chimney',
                'parent_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Kitchenware',
                'slug' => 'kitchenware',
                'icon' => 'fa-solid fa-utensils',
                'parent_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Bath & Body',
                'slug' => 'bath-body',
                'icon' => 'fa-solid fa-bath',
                'parent_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Cleaning Supplies',
                'slug' => 'cleaning-supplies',
                'icon' => 'fa-solid fa-broom',
                'parent_id' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Gardening Tools',
                'slug' => 'gardening-tools',
                'icon' => 'fa-solid fa-shovel',
                'parent_id' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($homeGardenSubcategories as $subcategory) {
            Category::create($subcategory);
        }
    
    }
}
