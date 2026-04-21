<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $phones = Category::query()->firstOrCreate(['name' => 'Phones']);
        $laptops = Category::query()->firstOrCreate(['name' => 'Laptops']);

        Product::query()->firstOrCreate(
            ['name' => 'iPhone 15'],
            ['price' => 999.99, 'category_id' => $phones->id, 'in_stock' => true, 'rating' => 4.7],
        );
        Product::query()->firstOrCreate(
            ['name' => 'Galaxy S24'],
            ['price' => 899.50, 'category_id' => $phones->id, 'in_stock' => false, 'rating' => 4.5],
        );
        Product::query()->firstOrCreate(
            ['name' => 'ThinkPad X1'],
            ['price' => 1499.00, 'category_id' => $laptops->id, 'in_stock' => true, 'rating' => 4.9],
        );

        Product::factory()
            ->count(20)
            ->state(function (array $attributes, Product $product) use ($phones, $laptops): array {
                $categoryId = (random_int(0, 1) === 0) ? $phones->id : $laptops->id;
                $price = random_int(100, 50_000) / 1.0;
                $rating = random_int(0, 50) / 10.0;
                $inStock = (bool) random_int(0, 1);

                return [
                    'category_id' => $categoryId,
                    'price' => number_format($price, 2, '.', ''),
                    'rating' => $rating,
                    'in_stock' => $inStock,
                ];
            })
            ->create();
    }
}
