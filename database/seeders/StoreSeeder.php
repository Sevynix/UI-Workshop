<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $catCoffee = Category::create(['name' => 'Coffee', 'slug' => 'coffee']);

        $products = [
            ['name' => 'Kopi Susu SI Classic', 'price' => 18700, 'old_price' => 22000, 'discount_label' => '15% Off', 'image' => 'images/product/1.png', 'rating' => 4],
            ['name' => 'Kopi Susu Aren', 'price' => 19550, 'old_price' => 23000, 'discount_label' => '15% Off', 'image' => 'images/product/2.png', 'rating' => 4],
            ['name' => 'OG Cold Brew', 'price' => 22000, 'old_price' => null, 'discount_label' => null, 'image' => 'images/product/3.png', 'rating' => 5],
            ['name' => 'Cafe Latte', 'price' => 25000, 'old_price' => null, 'discount_label' => null, 'image' => 'images/product/4.png', 'rating' => 5],
            ['name' => 'Caramel Macchiato', 'price' => 26000, 'old_price' => null, 'discount_label' => null, 'image' => 'images/product/5.png', 'rating' => 4],
            ['name' => 'Kopi Susu Rum', 'price' => 19550, 'old_price' => 23000, 'discount_label' => '15% Off', 'image' => 'images/product/6.png', 'rating' => 4],
            ['name' => 'Apple Cold Brew', 'price' => 22950, 'old_price' => 27000, 'discount_label' => '15% Off', 'image' => 'images/product/7.png', 'rating' => 4],
            ['name' => 'Salted Caramel Cold Brew', 'price' => 24650, 'old_price' => 29000, 'discount_label' => '15% Off', 'image' => 'images/product/8.png', 'rating' => 5],
            ['name' => 'Moccacino', 'price' => 24650, 'old_price' => 29000, 'discount_label' => '15% Off', 'image' => 'images/product/9.png', 'rating' => 4],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id' => $catCoffee->id,
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'price' => $p['price'],
                'old_price' => $p['old_price'],
                'discount_label' => $p['discount_label'],
                'image' => $p['image'],
                'rating' => $p['rating'],
                'description' => 'A delicious cup of ' . $p['name'] . ' made with the finest ingredients.',
            ]);
        }
    }
}
