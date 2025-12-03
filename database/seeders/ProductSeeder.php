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
        Product::create([
            'name' => 'Pisang Tanduk Original',
            'price' => 15000,
            'description' => 'Pisang Tanduk Goreng Original',
        ]);
        Product::create([
            'name' => 'Pisang Tanduk Keju Coklat',
            'price' => 20000,
            'description' => 'Pisang Tanduk Goreng dengan Keju dan Coklat',
        ]);
        Product::create([
            'name' => 'Pisang Tanduk Tiramisu',
            'price' => 22000,
            'description' => 'Pisang Tanduk Goreng dengan Topping Tiramisu',
        ]);
    }
}