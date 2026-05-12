<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Nugget',
                'description' => 'Berbagai jenis nugget beku dari ayam, sapi, dan ikan',
            ],
            [
                'name' => 'Sosis',
                'description' => 'Sosis beku dari berbagai bahan dan rasa',
            ],
            [
                'name' => 'Dimsum',
                'description' => 'Dimsum beku siap saji',
            ],
            [
                'name' => 'Kentang',
                'description' => 'Produk kentang beku seperti french fries dan hash brown',
            ],
            [
                'name' => 'Bakso',
                'description' => 'Bakso beku siap masak',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
