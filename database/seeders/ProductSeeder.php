<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            [
                'name'        => 'Laptop Asus ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price'       => 18000000,
                'stock'       => 10,
            ],
            [
                'name'        => 'Laptop Asus ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price'       => 18000000,
                'stock'       => 10,
            ],
            [
                'name'        => 'Laptop Asus ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price'       => 18000000,
                'stock'       => 10,
            ],
            [
                'name'        => 'Laptop Asus ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price'       => 18000000,
                'stock'       => 10,
            ],
            [
                'name'        => 'Laptop Asus ROG',
                'description' => 'Laptop gaming performa tinggi',
                'price'       => 18000000,
                'stock'       => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
