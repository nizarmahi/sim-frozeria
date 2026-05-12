<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $frozenFoods = [
            'Nugget Ayam', 'Sosis Sapi', 'Kebab Frozen', 'Dimsum Udang',
            'Ayam crispy', 'Kentang Goreng', 'Crispy Burger', 'Fish Roll',
            'Otak-otak', 'Bakso Frozen', 'Siomay', 'Cireng Frozen',
            'Tempura', 'Chicken Katsu', 'French Fries', 'Hash Brown',
        ];

        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->unique()->randomElement($frozenFoods) . ' ' . $this->faker->numberBetween(1, 100),
            'description' => $this->faker->optional()->sentence(),
            'stock' => $this->faker->numberBetween(0, 150),
            'min_stock' => $this->faker->numberBetween(5, 20),
            'sell_price' => $this->faker->randomElement([15000, 20000, 25000, 30000, 35000, 40000, 45000, 50000]),
            'purchase_price' => $this->faker->randomElement([10000, 15000, 20000, 25000, 30000, 35000]),
            'unit' => $this->faker->randomElement(['pcs', 'kg', 'pack']),
            'storage' => $this->faker->randomElement(['Freezer A', 'Freezer B', 'Freezer C', 'Chiller 1', 'Chiller 2', 'Rak Dingin']),
            'photo' => null,
        ];
    }
}
