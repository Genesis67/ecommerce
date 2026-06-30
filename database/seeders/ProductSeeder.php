<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Luxury Duvet Set',
                'slug' => 'luxury-duvet-set',
                'description' => 'Premium quality duvet set with 100% cotton fabric. Includes duvet cover and two pillow shams.',
                'price' => 18500,
                'compare_price' => 22000,
                'stock_quantity' => 10,
                'is_featured' => true,
                'images' => ['/images/duvet.jpg'],
                'category' => 'beddings'
            ],
            [
                'name' => 'Bath Accessory Set',
                'slug' => 'bath-accessory-set',
                'description' => 'Complete bathroom accessory set including soap dispenser, toothbrush holder, and tumbler.',
                'price' => 12000,
                'compare_price' => null,
                'stock_quantity' => 15,
                'is_featured' => true,
                'images' => ['/images/bath-accessories.jpg'],
                'category' => 'bathroom'
            ],
            [
                'name' => 'Non-Stick Cookware Set',
                'slug' => 'non-stick-cookware-set',
                'description' => '5-piece non-stick cookware set with durable coating and heat-resistant handles.',
                'price' => 35000,
                'compare_price' => 40000,
                'stock_quantity' => 8,
                'is_featured' => true,
                'images' => ['/images/cookware.jpg'],
                'category' => 'kitchenware'
            ],
            [
                'name' => 'Home Fragrance Kit',
                'slug' => 'home-fragrance-kit',
                'description' => 'Essential oil diffuser with 3 premium fragrance oils for a fresh-smelling home.',
                'price' => 8500,
                'compare_price' => null,
                'stock_quantity' => 20,
                'is_featured' => true,
                'images' => ['/images/fragrance.jpg'],
                'category' => 'home-essentials'
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('slug', $productData['category'])->first();
            if ($category) {
                unset($productData['category']);
                $productData['category_id'] = $category->id;
                Product::create($productData);
            }
        }
    }
}