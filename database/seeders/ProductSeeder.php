<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Nugget Ayam 500g',
                'description' => 'Nugget ayam premium dengan tekstur lembut dan renyah',
                'stock' => 50,
                'min_stock' => 10,
                'sell_price' => 35000,
                'purchase_price' => 25000,
                'unit' => 'pcs',
                'storage' => 'Freezer A',
                'photo' => null,
            ],
            [
                'name' => 'Nugget Sapi 250g',
                'description' => 'Nugget daging sapi pilihan',
                'stock' => 15,
                'min_stock' => 10,
                'sell_price' => 40000,
                'purchase_price' => 30000,
                'unit' => 'pcs',
                'storage' => 'Freezer B',
                'photo' => null,
            ],
            [
                'name' => 'Sosis Sapi Bratwurst',
                'description' => 'Sosis sapi gaya Jerman dengan bumbu khas',
                'stock' => 0,
                'min_stock' => 10,
                'sell_price' => 45000,
                'purchase_price' => 32000,
                'unit' => 'pcs',
                'storage' => 'Freezer C',
                'photo' => null,
            ],
            [
                'name' => 'Sosis Ayam 1kg',
                'description' => 'Sosis ayam kemasan besar untuk keluarga',
                'stock' => 30,
                'min_stock' => 10,
                'sell_price' => 50000,
                'purchase_price' => 38000,
                'unit' => 'pcs',
                'storage' => 'Chiller 1',
                'photo' => null,
            ],
            [
                'name' => 'Dimsum Udang Hakau',
                'description' => 'Dimsum hakau dengan isian udang segar',
                'stock' => 25,
                'min_stock' => 15,
                'sell_price' => 30000,
                'purchase_price' => 20000,
                'unit' => 'pcs',
                'storage' => 'Chiller 2',
                'photo' => null,
            ],
            [
                'name' => 'Dimsum Ayam Jamur',
                'description' => 'Dimsum dengan isian ayam dan jamur',
                'stock' => 18,
                'min_stock' => 15,
                'sell_price' => 28000,
                'purchase_price' => 18000,
                'unit' => 'pcs',
                'storage' => 'Freezer A',
                'photo' => null,
            ],
            [
                'name' => 'French Fries 1kg',
                'description' => 'Kentang goreng beku potongan lurus',
                'stock' => 10,
                'min_stock' => 20,
                'sell_price' => 35000,
                'purchase_price' => 25000,
                'unit' => 'pcs',
                'storage' => 'Freezer B',
                'photo' => null,
            ],
            [
                'name' => 'Hash Brown 500g',
                'description' => 'Kentang hash brown crispy',
                'stock' => 45,
                'min_stock' => 20,
                'sell_price' => 25000,
                'purchase_price' => 17000,
                'unit' => 'pcs',
                'storage' => 'Rak Dingin',
                'photo' => null,
            ],
            [
                'name' => 'Bakso Sapi Halus 500g',
                'description' => 'Bakso sapi halus kenyal',
                'stock' => 0,
                'min_stock' => 15,
                'sell_price' => 30000,
                'purchase_price' => 22000,
                'unit' => 'pcs',
                'storage' => 'Freezer C',
                'photo' => null,
            ],
            [
                'name' => 'Bakso Urat 500g',
                'description' => 'Bakso sapi dengan urat tambahan',
                'stock' => 20,
                'min_stock' => 15,
                'sell_price' => 32000,
                'purchase_price' => 24000,
                'unit' => 'pcs',
                'storage' => 'Chiller 1',
                'photo' => null,
            ],
        ];

        $categories = Category::all();

        foreach ($products as $index => $product) {
            $category = $categories[$index % $categories->count()];
            $product['category_id'] = $category->id_category;
            Product::create($product);
        }
    }
}
