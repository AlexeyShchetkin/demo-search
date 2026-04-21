<?php

declare(strict_types=1);

namespace App\Data\Product;

use App\Enums\ProductSort;

final readonly class ProductSearchFilters
{
    public function __construct(
        public ?string $q,
        public ?float $priceFrom,
        public ?float $priceTo,
        public ?int $categoryId,
        public ?bool $inStock,
        public ?float $ratingFrom,
        public ?ProductSort $sort,
        public ?int $perPage,
    ) {}

    public static function fromValidated(array $validated): self
    {
        $qRaw = data_get($validated, 'q');
        $q = is_string($qRaw) ? trim($qRaw) : null;
        if ($q === '') {
            $q = null;
        }

        $sortRaw = data_get($validated, 'sort');
        $sort = is_string($sortRaw) ? ProductSort::tryFrom($sortRaw) : null;

        $perPageRaw = data_get($validated, 'per_page');
        $perPage = is_numeric($perPageRaw) ? (int) $perPageRaw : null;

        $priceFromRaw = data_get($validated, 'price_from');
        $priceFrom = is_numeric($priceFromRaw) ? (float) $priceFromRaw : null;
        $priceToRaw = data_get($validated, 'price_to');
        $priceTo = is_numeric($priceToRaw) ? (float) $priceToRaw : null;

        $categoryIdRaw = data_get($validated, 'category_id');
        $categoryId = is_numeric($categoryIdRaw) ? (int) $categoryIdRaw : null;

        $inStockRaw = data_get($validated, 'in_stock');
        $inStock = is_bool($inStockRaw) ? $inStockRaw : null;

        $ratingFromRaw = data_get($validated, 'rating_from');
        $ratingFrom = is_numeric($ratingFromRaw) ? (float) $ratingFromRaw : null;

        return new self(
            q: $q,
            priceFrom: $priceFrom,
            priceTo: $priceTo,
            categoryId: $categoryId,
            inStock: $inStock,
            ratingFrom: $ratingFrom,
            sort: $sort,
            perPage: $perPage,
        );
    }
}
