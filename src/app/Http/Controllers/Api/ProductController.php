<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Product\ListProductsAction;
use App\Data\Product\ProductSearchFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductSearchRequest;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(ProductSearchRequest $request, ListProductsAction $action): AnonymousResourceCollection
    {
        $filters = ProductSearchFilters::fromValidated($request->validated());
        $paginator = $action->execute($filters);

        return ProductResource::collection($paginator);
    }
}
