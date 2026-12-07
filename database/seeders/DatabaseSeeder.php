<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ropa = Category::firstOrCreate(['name' => 'Ropa']);
        Category::firstOrCreate(['name' => 'Accesorios de vestir']);

        Product::firstOrCreate(
            ['name' => 'Camiseta Overskull', 'category_id' => $ropa->id],
            ['description' => 'Camiseta negra', 'price' => '89.90', 'stock' => 50],
        );

        Product::firstOrCreate(
            ['name' => 'Polo de overskull moda', 'category_id' => $ropa->id],
            ['description' => 'Polo de ejemplo', 'price' => '35.90', 'stock' => 18],
        );
    }
}