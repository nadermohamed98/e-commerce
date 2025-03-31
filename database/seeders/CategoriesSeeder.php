<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => "Phones",
                'slug' => Str::slug("Phones"),
                'image' => 'cat6.png', // Store images in public/storage/categories
            ],
            [
                'name' => "Head Phones",
                'slug' => Str::slug("Head Phones"),
                'image' => 'cat2.png',
            ],
            [
                'name' => "Smart Watch",
                'slug' => Str::slug("Smart Watch"),
                'image' => 'cat4.png',
            ],
            [
                'name' => "Cameras",
                'slug' => Str::slug("Cameras"),
                'image' => 'cat3.png',
            ],
            [
                'name' => "Hot off Power",
                'slug' => Str::slug("Hot off Power"),
                'image' => 'cat5.png',
            ],
            [
                'name' => "Gaming",
                'slug' => Str::slug("Gaming"),
                'image' => 'cat1.png',
            ],
            [
                'name' => "Head Phones 2",
                'slug' => Str::slug("Head Phones 2"),
                'image' => 'cat2.png',
            ],
            [
                'name' => "Smart Watch 2",
                'slug' => Str::slug("Smart Watch 2"),
                'image' => 'cat4.png',
            ],
            [
                'name' => "Cameras 2",
                'slug' => Str::slug("Cameras 2"),
                'image' => 'cat3.png',
            ],
            [
                'name' => "Hot off Power 2",
                'slug' => Str::slug("Hot off Power 2"),
                'image' => 'cat5.png',
            ],
            [
                'name' => "Gaming 2",
                'slug' => Str::slug("Gaming 2"),
                'image' => 'cat1.png',
            ],
        ];

        DB::table('categories')->insert($categories);
    }
}
