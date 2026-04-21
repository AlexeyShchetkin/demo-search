<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        /** @var array<int, string> $words */
        $words = $this->faker->unique()->words(nb: 2);
        $name = implode(' ', $words);

        return [
            'name' => ucfirst($name),
        ];
    }
}
