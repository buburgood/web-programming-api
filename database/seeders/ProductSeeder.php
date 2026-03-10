<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            ['name' => 'Laptop',  'description' => '16GB RAM',  'price' => 999.99,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mouse',   'description' => 'Wireless',  'price' => 29.99,   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Monitor', 'description' => '4K Display','price' => 499.99,  'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}