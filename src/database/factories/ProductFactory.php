<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $price = $this->faker->randomFloat(nbMaxDecimals: 2, min: 1, max: 50_000);
        /** @var array<int, string> $words */
        $words = $this->faker->unique()->words(nb: 3);
        $name = implode(' ', $words);

        return [
            'name' => ucfirst($name),
            'price' => number_format($price, 2, '.', ''),
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'in_stock' => $this->faker->boolean(chanceOfGettingTrue: 80),
            'rating' => $this->faker->randomFloat(nbMaxDecimals: 1, min: 1, max: 5),
        ];
    }
}
