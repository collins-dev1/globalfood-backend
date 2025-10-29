<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Organic Apples', 'description' => 'Fresh organic apples from local farms', 'price' => 4.99, 'category' => 'fruits', 'icon' => '🍎', 'badge' => 'Organic', 'stock' => 100, 'rating' => 4.8],
            ['name' => 'Fresh Tomatoes', 'description' => 'Vine-ripened juicy tomatoes', 'price' => 3.49, 'category' => 'vegetables', 'icon' => '🍅', 'badge' => 'Fresh', 'stock' => 150, 'rating' => 4.5],
            ['name' => 'Whole Milk', 'description' => 'Pure farm-fresh whole milk', 'price' => 2.99, 'category' => 'dairy', 'icon' => '🥛', 'badge' => 'Popular', 'stock' => 80, 'rating' => 4.8],
            ['name' => 'Brown Rice', 'description' => 'Premium quality brown rice', 'price' => 5.99, 'category' => 'grains', 'icon' => '🍚', 'badge' => 'Bestseller', 'stock' => 60, 'rating' => 4.6],
            ['name' => 'Fresh Bananas', 'description' => 'Sweet ripe bananas', 'price' => 2.49, 'category' => 'fruits', 'icon' => '🍌', 'badge' => 'Sale', 'stock' => 200, 'rating' => 4.7],
            ['name' => 'Organic Carrots', 'description' => 'Crunchy organic carrots', 'price' => 1.99, 'category' => 'vegetables', 'icon' => '🥕', 'badge' => 'Organic', 'stock' => 120, 'rating' => 4.9],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
