<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'iPhone 15 Pro',
                'price' => 1200.00,
                'description' => 'Latest Apple flagship smartphone.',
                'qty' => 10,
                'image' => null, 
                'category_id' => 1, 
                'user_id' => 1,     
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'price' => 999.00,
                'description' => 'Newest Samsung Galaxy series model.',
                'qty' => 15,
                'image' => null,
                'category_id' => 1,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dell Inspiron Laptop',
                'price' => 850.00,
                'description' => 'High-performance laptop for work & school.',
                'qty' => 8,
                'image' => null,
                'category_id' => 2,
                'user_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
