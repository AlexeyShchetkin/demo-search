<?php

declare(strict_types=1);

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ListProductsTest extends TestCase
{
    use RefreshDatabase;

    private Category $phones;

    private Category $laptops;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var Category $phones */
        $phones = Category::factory()->create(['name' => 'Phones']);
        /** @var Category $laptops */
        $laptops = Category::factory()->create(['name' => 'Laptops']);

        $this->phones = $phones;
        $this->laptops = $laptops;

        Product::factory()->create([
            'name' => 'Galaxy S24',
            'price' => '899.50',
            'category_id' => $this->phones->id,
            'in_stock' => false,
            'rating' => 4.5,
            'created_at' => now()->subDays(2),
        ]);

        Product::factory()->create([
            'name' => 'iPhone 15',
            'price' => '999.99',
            'category_id' => $this->phones->id,
            'in_stock' => true,
            'rating' => 4.7,
            'created_at' => now()->subDay(),
        ]);

        Product::factory()->create([
            'name' => 'ThinkPad X1',
            'price' => '1499.00',
            'category_id' => $this->laptops->id,
            'in_stock' => true,
            'rating' => 4.9,
            'created_at' => now()->subHours(2),
        ]);
    }

    public function test_returns_paginated_collection_shape(): void
    {
        $response = $this->getJson('/api/v1/products');

        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'price', 'category_id', 'in_stock', 'rating', 'created_at', 'updated_at'],
            ],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'from', 'last_page', 'links', 'path', 'per_page', 'to', 'total'],
        ]);
    }

    public function test_default_sort_is_newest(): void
    {
        $response = $this->getJson('/api/v1/products');

        $response->assertOk();
        $response->assertJsonPath('data.0.name', 'ThinkPad X1');
        $response->assertJsonPath('data.1.name', 'iPhone 15');
        $response->assertJsonPath('data.2.name', 'Galaxy S24');
    }

    public function test_filter_q_empty_string_is_treated_as_null(): void
    {
        $response = $this->getJson('/api/v1/products?q=');

        $response->assertOk();
        $response->assertJsonPath('meta.total', 3);
    }

    public function test_filter_q_matches_name_substring(): void
    {
        $response = $this->getJson('/api/v1/products?q=iphone');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'iPhone 15');
    }

    public function test_filter_price_from_boundary_zero(): void
    {
        $response = $this->getJson('/api/v1/products?price_from=0');

        $response->assertOk();
        $response->assertJsonPath('meta.total', 3);
    }

    public function test_filter_price_range_inclusive(): void
    {
        $response = $this->getJson('/api/v1/products?price_from=900&price_to=1000');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'iPhone 15');
    }

    public function test_filter_category_id(): void
    {
        $response = $this->getJson('/api/v1/products?category_id='.$this->laptops->id);

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', 'ThinkPad X1');
    }

    public function test_filter_in_stock_true_and_false(): void
    {
        $inStock = $this->getJson('/api/v1/products?in_stock=true');
        $inStock->assertOk();
        $inStock->assertJsonPath('meta.total', 2);

        $outOfStock = $this->getJson('/api/v1/products?in_stock=false');
        $outOfStock->assertOk();
        $outOfStock->assertJsonPath('meta.total', 1);
        $outOfStock->assertJsonPath('data.0.name', 'Galaxy S24');
    }

    public function test_filter_rating_from_boundaries(): void
    {
        $zero = $this->getJson('/api/v1/products?rating_from=0');
        $zero->assertOk();
        $zero->assertJsonPath('meta.total', 3);

        $five = $this->getJson('/api/v1/products?rating_from=5');
        $five->assertOk();
        $five->assertJsonPath('meta.total', 0);
    }

    public function test_sort_price_asc_and_desc(): void
    {
        $asc = $this->getJson('/api/v1/products?sort=price_asc');
        $asc->assertOk();
        $asc->assertJsonPath('data.0.name', 'Galaxy S24');
        $asc->assertJsonPath('data.2.name', 'ThinkPad X1');

        $desc = $this->getJson('/api/v1/products?sort=price_desc');
        $desc->assertOk();
        $desc->assertJsonPath('data.0.name', 'ThinkPad X1');
        $desc->assertJsonPath('data.2.name', 'Galaxy S24');
    }

    public function test_sort_rating_desc(): void
    {
        $response = $this->getJson('/api/v1/products?sort=rating_desc');

        $response->assertOk();
        $response->assertJsonPath('data.0.name', 'ThinkPad X1');
        $response->assertJsonPath('data.2.name', 'Galaxy S24');
    }

    public function test_pagination_per_page_and_page(): void
    {
        $page1 = $this->getJson('/api/v1/products?per_page=2&page=1');
        $page1->assertOk();
        $page1->assertJsonCount(2, 'data');
        $page1->assertJsonPath('meta.per_page', 2);
        $page1->assertJsonPath('meta.current_page', 1);

        $page2 = $this->getJson('/api/v1/products?per_page=2&page=2');
        $page2->assertOk();
        $page2->assertJsonCount(1, 'data');
        $page2->assertJsonPath('meta.current_page', 2);
    }

    public function test_validation_errors_for_all_fields_with_null_and_boundaries(): void
    {
        $response = $this->getJson('/api/v1/products?'
            .'q%5B%5D=1' // q[]=1
            .'&price_from=-1'
            .'&price_to=-1'
            .'&category_id=0'
            .'&in_stock=maybe'
            .'&rating_from=5.1'
            .'&sort=unknown'
            .'&per_page=0'
            .'&page=0'
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'q',
            'price_from',
            'price_to',
            'category_id',
            'rating_from',
            'sort',
            'per_page',
            'page',
        ]);
    }

    public function test_invalid_in_stock_is_treated_as_null_and_does_not_filter(): void
    {
        $response = $this->getJson('/api/v1/products?in_stock=maybe');

        $response->assertOk();
        $response->assertJsonPath('meta.total', 3);
    }

    public function test_validation_price_from_must_be_lte_price_to(): void
    {
        $response = $this->getJson('/api/v1/products?price_from=200&price_to=100');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['price_from']);
    }

    public function test_validation_price_to_must_be_gte_price_from(): void
    {
        $response = $this->getJson('/api/v1/products?price_from=200&price_to=199');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['price_to']);
    }

    public function test_validation_category_id_must_exist(): void
    {
        $missingId = Category::query()->max('id') + 100;

        $response = $this->getJson('/api/v1/products?category_id='.$missingId);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['category_id']);
    }

    public function test_validation_per_page_max_100_and_page_min_1(): void
    {
        $response = $this->getJson('/api/v1/products?per_page=101&page=1');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['per_page']);
    }
}
