<?php

namespace Database\Seeders; // INI BARIS YANG HARUS ADA

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
   public function run(): void
{
    \App\Models\Category::create(['name' => 'Obat Bebas']);
    \App\Models\Product::create(['category_id' => 1, 'name' => 'Paracetamol 500mg', 'price' => 15000, 'stock' => 100]);
}
}