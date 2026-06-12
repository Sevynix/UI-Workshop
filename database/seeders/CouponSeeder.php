<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Coupon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Coupon::create([
            'code' => 'PROMO20',
            'type' => 'percent',
            'value' => 20, // 20% discount
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'DISKON50K',
            'type' => 'fixed',
            'value' => 50000, // Rp 50.000 discount
            'is_active' => true,
        ]);
    }
}
