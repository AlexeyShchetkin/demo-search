<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Data\Product\ProductSearchFilters;
use App\Enums\ProductSort;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

final class ProductSearchService
{
    public function query(ProductSearchFilters $filters): Builder
    {
        $query = Product::query();

        if ($filters->q !== null) {
            $query->where('name', 'like', '%'.$filters->q.'%');
        }

        if ($filters->priceFrom !== null) {
            $query->where('price', '>=', $filters->priceFrom);
        }

        if ($filters->priceTo !== null) {
            $query->where('price', '<=', $filters->priceTo);
        }

        if ($filters->categoryId !== null) {
            $query->where('category_id', '=', $filters->categoryId);
        }

        if ($filters->inStock !== null) {
            $query->where('in_stock', '=', $filters->inStock);
        }

        if ($filters->ratingFrom !== null) {
            $query->where('rating', '>=', $filters->ratingFrom);
        }

        $sort = $filters->sort ?? ProductSort::NEWEST;

        match ($sort) {
            ProductSort::PRICE_ASC => $query->orderBy('price')->orderBy('id'),
            ProductSort::PRICE_DESC => $query->orderByDesc('price')->orderBy('id'),
            ProductSort::RATING_DESC => $query->orderByDesc('rating')->orderBy('id'),
            ProductSort::NEWEST => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        return $query;
    }
}
