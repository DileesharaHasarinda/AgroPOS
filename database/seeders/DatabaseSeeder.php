<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@agropos.com',
            'password' => bcrypt('password'),
        ]);

        $categories = [
            'Nitrogen Fertilizers',
            'Phosphate Fertilizers',
            'Potash Fertilizers',
            'Organic Fertilizers',
            'Pesticides',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }

        Product::create([
            'category_id' => 1,
            'name' => 'Urea 46%',
            'sku' => 'UREA-46',
            'unit' => 'bag',
            'cost_price' => 3200,
            'selling_price' => 3800,
            'stock_quantity' => 150,
            'reorder_level' => 20,
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'Triple Super Phosphate',
            'sku' => 'TSP-01',
            'unit' => 'bag',
            'cost_price' => 4500,
            'selling_price' => 5200,
            'stock_quantity' => 80,
            'reorder_level' => 15,
        ]);

        Product::create([
            'category_id' => 3,
            'name' => 'Muriate of Potash',
            'sku' => 'MOP-01',
            'unit' => 'bag',
            'cost_price' => 4000,
            'selling_price' => 4700,
            'stock_quantity' => 60,
            'reorder_level' => 10,
        ]);
    }
}
