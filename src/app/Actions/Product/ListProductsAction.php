<?php

declare(strict_types=1);

namespace App\Actions\Product;

use App\Data\Product\ProductSearchFilters;
use App\Services\Product\ProductSearchService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ListProductsAction
{
    public function __construct(
        private readonly ProductSearchService $searchService,
    ) {}

    public function execute(ProductSearchFilters $filters): LengthAwarePaginator
    {
        $query = $this->searchService->query($filters)->select([
            'id',
            'name',
            'price',
            'category_id',
            'in_stock',
            'rating',
            'created_at',
            'updated_at',
        ]);

        $perPage = $filters->perPage ?? 15;

        return $query
            ->paginate(perPage: $perPage)
            ->withQueryString();
    }
}
