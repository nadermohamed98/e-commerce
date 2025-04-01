<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::create([
            'code' => 'COUPON_1',
            'name' => 'Shop 50%',
            'description' => 'desc',
            'discount' => 50,
            'discount_type' => 'percent',
            'start_date' => now(),
            'end_date' => now(),
        ]);
    }
}
