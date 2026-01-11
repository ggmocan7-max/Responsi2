<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Motor Yamaha Aerox',
            'description' => 'Aerox connected 250cc',
            'price' => 250000,
            'image' => 'https://placehold.co/600x400?text=Yamaha+Aerox',
            'category_id' => 1, // pastikan kategori dengan ID 1 ada
        ]);

        Product::create([
            'name' => 'Honda Beat Street',
            'description' => 'Beat Street 110cc',
            'price' => 180000,
            'image' => 'https://placehold.co/600x400?text=Honda+Beat',
            'category_id' => 1,
        ]);
    }
}