<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Beddings', 'slug' => 'beddings', 'icon' => '🛏️', 'description' => 'Comfortable and stylish beddings'],
            ['name' => 'Bathroom', 'slug' => 'bathroom', 'icon' => '🚿', 'description' => 'Bathroom essentials and accessories'],
            ['name' => 'Kitchenware', 'slug' => 'kitchenware', 'icon' => '🍳', 'description' => 'Quality kitchen tools and cookware'],
            ['name' => 'Home Essentials', 'slug' => 'home-essentials', 'icon' => '🏠', 'description' => 'Everything you need for your home'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}