<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1, 
                'name' => "A6–100 Virtual Explorer",
                'slug' => Str::slug("A6–100 Virtual Explorer"),
                'description' => "A powerful VR headset for an immersive experience.",
                'image' => 'prod1.png',
                'price' => 299.99,
                'sale_price' => 249.99,
                'stock' => 50,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 2, 
                'name' => "H14,5G Gaming Monitor",
                'slug' => Str::slug("H14,5G Gaming Monitor"),
                'description' => "A high-refresh-rate monitor for the best gaming performance.",
                'image' => 'prod2.png',
                'price' => 599.99,
                'sale_price' => 599.99,
                'stock' => 30,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 3, 
                'name' => "8–Points Combat Chair",
                'slug' => Str::slug("8–Points Combat Chair"),
                'description' => "Ergonomic gaming chair with lumbar support.",
                'image' => 'prod3.png',
                'price' => 349.99,
                'sale_price' => 299.99,
                'stock' => 20,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 4, 
                'name' => "4K Ultra HD Action Camera",
                'slug' => Str::slug("4K Ultra HD Action Camera"),
                'description' => "Capture every moment in stunning 4K resolution.",
                'image' => 'prod4.png',
                'price' => 199.99,
                'sale_price' => 179.99,
                'stock' => 40,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 5, 
                'name' => "Wireless Noise-Canceling Headphones",
                'slug' => Str::slug("Wireless Noise-Canceling Headphones"),
                'description' => "Crystal-clear sound with active noise cancellation.",
                'image' => 'prod5.png',
                'price' => 149.99,
                'sale_price' => 129.99,
                'stock' => 35,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 6, 
                'name' => "Smartwatch Pro Max",
                'slug' => Str::slug("Smartwatch Pro Max"),
                'description' => "Advanced fitness tracking with heart rate monitor.",
                'image' => 'prod6.png',
                'price' => 199.99,
                'sale_price' => 179.99,
                'stock' => 45,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 1, 
                'name' => "Ultra Fast 5G Smartphone",
                'slug' => Str::slug("Ultra Fast 5G Smartphone"),
                'description' => "Flagship smartphone with stunning display and performance.",
                'image' => 'prod7.png',
                'price' => 999.99,
                'sale_price' => 899.99,
                'stock' => 15,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 2, 
                'name' => "Mechanical Gaming Keyboard",
                'slug' => Str::slug("Mechanical Gaming Keyboard"),
                'description' => "RGB backlit keys with high-speed response time.",
                'image' => 'prod8.png',
                'price' => 129.99,
                'sale_price' => 109.99,
                'stock' => 50,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 3, 
                'name' => "Wireless Ergonomic Mouse",
                'slug' => Str::slug("Wireless Ergonomic Mouse"),
                'description' => "Lightweight and designed for comfortable usage.",
                'image' => 'prod1.png',
                'price' => 79.99,
                'sale_price' => 69.99,
                'stock' => 60,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 4, 
                'name' => "Noise-Canceling Earbuds",
                'slug' => Str::slug("Noise-Canceling Earbuds"),
                'description' => "True wireless earbuds with superior sound quality.",
                'image' => 'prod2.png',
                'price' => 99.99,
                'sale_price' => 89.99,
                'stock' => 70,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 5, 
                'name' => "Portable Bluetooth Speaker",
                'slug' => Str::slug("Portable Bluetooth Speaker"),
                'description' => "Compact yet powerful speaker with deep bass.",
                'image' => 'prod3.png',
                'price' => 59.99,
                'sale_price' => 49.99,
                'stock' => 80,
                'total_sales' => rand(1,100),
            ],
            [
                'category_id' => 6, 
                'name' => "Gaming Headset Pro",
                'slug' => Str::slug("Gaming Headset Pro"),
                'description' => "Immersive surround sound for the best gaming experience.",
                'image' => 'prod4.png',
                'price' => 129.99,
                'sale_price' => 119.99,
                'stock' => 25,
                'total_sales' => rand(1,100),
            ],
        ];

        DB::table('products')->insert($products);
    }
}
