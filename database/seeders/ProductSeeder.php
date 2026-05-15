<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [

            // Makanan
            ['category_id' => 1, 'sku' => 'FD001', 'name' => 'Indomie Goreng', 'buy_price' => 2500, 'sell_price' => 3000, 'stock' => 50],
            ['category_id' => 1, 'sku' => 'FD002', 'name' => 'Indomie Rebus', 'buy_price' => 2500, 'sell_price' => 3000, 'stock' => 45],
            ['category_id' => 1, 'sku' => 'FD003', 'name' => 'Mie Sedap Goreng', 'buy_price' => 2400, 'sell_price' => 2900, 'stock' => 30],
            ['category_id' => 1, 'sku' => 'FD004', 'name' => 'Sarimi Goreng', 'buy_price' => 2300, 'sell_price' => 2800, 'stock' => 25],

            // Minuman
            ['category_id' => 2, 'sku' => 'DR001', 'name' => 'Aqua Botol 600ml', 'buy_price' => 3000, 'sell_price' => 3500, 'stock' => 100],
            ['category_id' => 2, 'sku' => 'DR002', 'name' => 'Coca Cola 390ml', 'buy_price' => 5500, 'sell_price' => 6500, 'stock' => 40],
            ['category_id' => 2, 'sku' => 'DR003', 'name' => 'Fanta 390ml', 'buy_price' => 5500, 'sell_price' => 6500, 'stock' => 35],
            ['category_id' => 2, 'sku' => 'DR004', 'name' => 'Teh Botol Sosro', 'buy_price' => 4500, 'sell_price' => 5500, 'stock' => 60],

            // Snack
            ['category_id' => 3, 'sku' => 'SN001', 'name' => 'Chitato BBQ', 'buy_price' => 8500, 'sell_price' => 10000, 'stock' => 20],
            ['category_id' => 3, 'sku' => 'SN002', 'name' => 'Lays Classic', 'buy_price' => 8000, 'sell_price' => 9500, 'stock' => 25],
            ['category_id' => 3, 'sku' => 'SN003', 'name' => 'Qtela 500g', 'buy_price' => 12000, 'sell_price' => 14000, 'stock' => 15],

        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['sku' => $product['sku']],
                $product
            );
        }
    }
}