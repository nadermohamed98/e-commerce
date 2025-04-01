<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Header;
use Illuminate\Database\Seeder;

class HeaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Header::create([
            'supporting_menu_title' => 'Summer Sale For All Swim Suits And Free Express Delivery - OFF 50%!',
            'brand_name' => 'El-Baraka',
            'coupon_id' => Coupon::first()->id,
        ]);
    }
}
