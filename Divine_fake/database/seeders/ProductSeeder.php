<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();

        Product::create([
            'category_id' => $category->id,
            'name' => 'Steam Wallet 100k',
            'slug' => Str::slug('Steam Wallet 100k'),
            'type' => 'code',
            'price' => 100000,
            'description' => 'Code Steam Wallet mệnh giá 100k',
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Netflix Premium 1 tháng',
            'slug' => Str::slug('Netflix Premium 1 tháng'),
            'type' => 'account',
            'price' => 89000,
            'description' => 'Tài khoản Netflix Premium dùng 1 tháng',
        ]);
    }
}

