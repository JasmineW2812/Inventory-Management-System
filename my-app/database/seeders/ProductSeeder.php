<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 30; $i++) {
            DB::table('products')->insert([
                'image_path' => 'uploads/products/1734088439.jpg',
                'name' => Str::random(10),
                'platform' => $this->getRandomPlatform(),
                'product_type' => $this->getRandomProductType(),
                'price' => rand(100, 9999),
                'stock_quantity' => rand(1, 100),
                'units_sold' => 0,
                'description' => Str::random(200),
            ]);
        }
    }

    private function getRandomPlatform(): string
    {
        $platforms = ['Other', 'PC', 'PlayStation', 'Xbox'];
        return $platforms[array_rand($platforms)];
    }

    private function getRandomProductType(): string
    {
        $productTypes = ['Console', 'Game', 'Accessory'];
        return $productTypes[array_rand($productTypes)]; 
    }
}
